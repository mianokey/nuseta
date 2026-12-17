<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\LegacyMemberLookupService;
use App\Services\NusetaIdService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Collection;

class AdminAccessController extends Controller
{
    public function members(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $members = User::query()
            ->with('roles')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%')
                        ->orWhere('nuseta_id', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('pages.admin-member-roles', [
            'members' => $members,
            'roles' => Role::query()
                ->where('guard_name', 'web')
                ->orderBy('name')
                ->get(),
            'search' => $search,
        ]);
    }

    public function updateMemberRoles(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'You cannot change your own roles here.');

        $data = $request->validate([
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ]);

        $roles = Role::query()
            ->where('guard_name', 'web')
            ->whereIn('id', $data['roles'] ?? [])
            ->get();

        $user->syncRoles($roles);

        return back()->with('status', 'Roles updated for '.$user->name.'.');
    }

    public function index(): View
    {
        return view('pages.admin-access', [
            'roles' => Role::query()->withCount('users')->orderBy('name')->get(),
        ]);
    }

    public function permissions(): View
    {
        return view('pages.admin-permissions', [
            'permissions' => Permission::query()
                ->withCount('roles')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function storeRole(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')->where('guard_name', 'web'),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role = Role::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        $role->syncPermissions(
            Permission::query()
                ->whereIn('id', $data['permissions'] ?? [])
                ->get()
        );

        return back()->with('status', 'Role created.');
    }

    public function updateRole(Request $request, Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($role->id),
            ],
        ]);

        $role->update(['name' => $data['name']]);

        return back()->with('status', 'Role updated.');
    }

    public function editRolePermissions(Role $role): View
    {
        abort_unless($role->guard_name === 'web', 404);

        return view('pages.admin-role-permissions', [
            'role' => $role->load('permissions'),
            'permissions' => Permission::query()
                ->where('guard_name', 'web')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function updateRolePermissions(Request $request, Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);

        $data = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->syncPermissions(
            Permission::query()
                ->where('guard_name', 'web')
                ->whereIn('id', $data['permissions'] ?? [])
                ->get()
        );

        return redirect()
            ->route('admin.access.index')
            ->with('status', 'Permissions updated for '.$role->name.'.');
    }

    public function destroyRole(Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);

        if ($role->users()->exists()) {
            return back()->withErrors([
                'role' => 'This role is assigned to members and cannot be deleted yet.',
            ]);
        }

        $role->delete();

        return back()->with('status', 'Role deleted.');
    }

    public function storePermission(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('permissions', 'name')->where('guard_name', 'web'),
            ],
        ]);

        Permission::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        return back()->with('status', 'Permission created.');
    }

    public function updatePermission(Request $request, Permission $permission): RedirectResponse
    {
        abort_unless($permission->guard_name === 'web', 404);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('permissions', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($permission->id),
            ],
        ]);

        $permission->update(['name' => $data['name']]);

        app(\Spatie\Permission\PermissionRegistrar::class)
            ->forgetCachedPermissions();

        return back()->with('status', 'Permission updated.');
    }

    public function destroyPermission(Permission $permission): RedirectResponse
    {
        abort_unless($permission->guard_name === 'web', 404);

        if ($permission->roles()->exists()) {
            return back()->withErrors([
                'permission' => 'This permission is assigned to roles and cannot be deleted yet.',
            ]);
        }

        $permission->delete();

        app(\Spatie\Permission\PermissionRegistrar::class)
            ->forgetCachedPermissions();

        return back()->with('status', 'Permission deleted.');
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE MEMBER
    |--------------------------------------------------------------------------
    */

    public function createMember(): View
    {
        return view('pages.admin-member-create', [
            'roles' => Role::query()
                ->where('guard_name', 'web')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EXISTING ACCOUNT LOOKUP
    |--------------------------------------------------------------------------
    |
    | An account is considered to exist if EITHER the supplied email
    | OR the supplied mobile number matches an existing NUSETA account.
    |
    */

private function existingAccountMatches(
    string $email,
    array $phoneVariants
): Collection {
    if ($email === '' && $phoneVariants === []) {
        return collect();
    }

    return User::query()
        ->where(function (Builder $query) use ($email, $phoneVariants): void {
            if ($email !== '') {
                $query->whereRaw('LOWER(TRIM(email)) = ?', [$email]);
            }

            if ($phoneVariants !== []) {
                if ($email !== '') {
                    $query->orWhereIn('phone', $phoneVariants);
                } else {
                    $query->whereIn('phone', $phoneVariants);
                }
            }
        })
        ->limit(10)
        ->get();
}


    /*
    |--------------------------------------------------------------------------
    | LOOK UP MEMBER
    |--------------------------------------------------------------------------
    */

    public function lookupMember(
        Request $request,
        LegacyMemberLookupService $legacyLookup
    ): JsonResponse {
        $data = $request->validate([
            'email' => ['nullable', 'email', 'max:255', 'required_without:phone'],
            'phone' => ['nullable', 'string', 'max:32', 'required_without:email'],
        ]);

        $email = Str::lower(trim((string) ($data['email'] ?? '')));
        $phone = trim((string) ($data['phone'] ?? ''));

        $phoneVariants = $legacyLookup->mobileVariants($phone);

        /*
         * FIRST CHECK:
         * Search the new NUSETA users table.
         *
         * Either email OR phone matching an account means that
         * the account already exists.
         */

        $existingAccounts = $this->existingAccountMatches(
            $email,
            $phoneVariants
        );

        if ($existingAccounts->isNotEmpty()) {
            $account = $existingAccounts->first();

            return response()->json([
                'status' => 'existing_account',
                'message' => 'An account already exists using the supplied email address or mobile number. Please check the existing member account before proceeding.',
                'account' => [
                    'id' => $account->id,
                    'name' => $account->name,
                    'email' => $account->email,
                    'phone' => $account->phone,
                    'nuseta_id' => $account->nuseta_id,
                ],
            ], 409);
        }

        /*
         * SECOND CHECK:
         * Search legacy records using email OR mobile.
         */

        $legacyMembers = $legacyLookup->find($email, $phone);

        if ($legacyMembers->isEmpty()) {
            return response()->json([
                'status' => 'no_match',
                'message' => 'No existing NUSETA account or legacy member record was found. You can continue with a new registration.',
            ]);
        }

        /*
         * More than one legacy record:
         * Return all matching records so the administrator
         * can choose which record should populate the form.
         */

        if ($legacyMembers->count() > 1) {
            return response()->json([
                'status' => 'multiple_matches',
                'message' => 'More than one legacy member record matches these contact details. Select the correct record to populate the registration form.',
                'members' => $legacyMembers->map(function ($member) {
                    return $this->formatLegacyMember($member);
                })->values(),
            ]);
        }

        /*
         * Exactly one legacy record:
         * Automatically return its available information.
         */

        $legacy = $legacyMembers->first();

        return response()->json([
            'status' => 'legacy_match',
            'message' => 'An existing legacy member record was found. Its available details have been retrieved.',
            'member' => $this->formatLegacyMember($legacy),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT LEGACY MEMBER
    |--------------------------------------------------------------------------
    */

    private function formatLegacyMember(object $member): array
    {
        return [
            'legacy_biodata_id' => $member->id,
            'nuseta_id' => $member->nst_id,
            'title' => trim((string) $member->user_pref_title),
            'name' => trim((string) $member->full_name),
            'email' => trim((string) $member->email),
            'phone' => trim((string) $member->mobile),
            'current_location' => trim((string) $member->curr_location),
            'gender' => strtoupper(trim((string) $member->gender)),
            'membership_type' => strtoupper(trim((string) $member->memb_type)),
            'institution' => trim((string) $member->chapter),
            'region' => strtoupper(trim((string) $member->region)),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | STORE MEMBER
    |--------------------------------------------------------------------------
    */

    public function storeMember(
        Request $request,
        NusetaIdService $nusetaIds,
        LegacyMemberLookupService $legacyLookup
    ): RedirectResponse {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'in:Mr.,Ms.,Mrs.,Prof,Dr.,Pastor,Reverend'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^[0-9+() -]{7,32}$/'],
            'whatsapp_phone' => ['nullable', 'string', 'regex:/^[0-9+() -]{7,32}$/'],
            'current_location' => ['required', 'string', 'max:160'],
            'gender' => ['required', 'in:MALE,FEMALE'],
            'membership_type' => ['required', 'in:STUDENT,EX-STUDENT,ASSOCIATE,AFFILIATE'],
            'institution' => [
                'nullable',
                'string',
                'max:255',
                'required_if:membership_type,STUDENT',
            ],
            'region' => [
                'nullable',
                'in:NAKURU,NAIROBI',
                'required_unless:membership_type,STUDENT',
            ],
            'legacy_biodata_id' => ['nullable', 'integer'],
            'role_id' => ['nullable', 'integer', 'exists:roles,id'],
        ]);

        $email = Str::lower(trim($data['email']));
        $phone = trim($data['phone']);
        $phoneVariants = $legacyLookup->mobileVariants($phone);

        /*
         * Recheck the new NUSETA database before creating the account.
         * Either matching identifier blocks duplicate registration.
         */

        if ($this->existingAccountMatches($email, $phoneVariants)->isNotEmpty()) {
            return back()
                ->withErrors([
                    'email' => 'An existing NUSETA account already uses this email address or mobile number. Please check the existing account.',
                ])
                ->withInput();
        }

        /*
         * Recheck legacy records on submission.
         * Never trust a legacy ID posted by the browser.
         */

        $legacyMembers = $legacyLookup->find($email, $phone);

        $legacyId = null;

        if ($legacyMembers->count() === 1) {
            // Automatically associate the single matching legacy record.
            $legacyId = (int) $legacyMembers->first()->id;

            if (! empty($data['legacy_biodata_id'])
                && (int) $data['legacy_biodata_id'] !== $legacyId) {
                return back()
                    ->withErrors([
                        'legacy_biodata_id' => 'The selected legacy record does not match the current contact details.',
                    ])
                    ->withInput();
            }
        } elseif ($legacyMembers->count() > 1) {
            // Multiple matches require an explicit administrator selection.
            $selectedId = (int) ($data['legacy_biodata_id'] ?? 0);

            $selectedMember = $legacyMembers->firstWhere('id', $selectedId);

            if (! $selectedMember) {
                return back()
                    ->withErrors([
                        'legacy_biodata_id' => 'Several legacy records match these contact details. Please select the correct member record before creating the account.',
                    ])
                    ->withInput();
            }

            $legacyId = (int) $selectedMember->id;
        } elseif (! empty($data['legacy_biodata_id'])) {
            return back()
                ->withErrors([
                    'legacy_biodata_id' => 'The selected legacy member record could not be verified against the supplied email or mobile number.',
                ])
                ->withInput();
        }

        /*
         * Prevent linking one legacy record to multiple NUSETA accounts.
         */

        if ($legacyId !== null && User::query()
            ->where('legacy_biodata_id', $legacyId)
            ->exists()) {
            return back()
                ->withErrors([
                    'legacy_biodata_id' => 'This legacy member record is already linked to a NUSETA account.',
                ])
                ->withInput();
        }

        $member = DB::transaction(function () use (
            $data,
            $email,
            $phone,
            $legacyId,
            $phoneVariants,
            $nusetaIds
        ) {
            /*
             * Final duplicate check inside the transaction.
             */

            if ($this->existingAccountMatches($email, $phoneVariants)->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'email' => 'An existing NUSETA account already uses this email address or mobile number.',
                ]);
            }

            if ($legacyId !== null && User::query()
                ->where('legacy_biodata_id', $legacyId)
                ->exists()) {
                throw ValidationException::withMessages([
                    'legacy_biodata_id' => 'This legacy member record has already been linked to another NUSETA account.',
                ]);
            }

            $member = User::create([
                'name' => $data['name'],
                'title' => $data['title'],
                'email' => $email,
                'phone' => $phone,
                'whatsapp_phone' => $data['whatsapp_phone'] ?: $phone,
                'current_location' => $data['current_location'],
                'gender' => $data['gender'],
                'membership_type' => $data['membership_type'],
                'institution' => $data['institution'] ?? null,
                'region' => $data['region'] ?? null,
                'legacy_biodata_id' => $legacyId,
                'password' => Str::random(64),
                'password_setup_required' => true,
            ]);

            /*
             * Preserve the existing NUSETA ID assignment behaviour.
             */

            if ($member->legacy_biodata_id !== null) {
                $nusetaIds->assignForExistingMember($member);
            } else {
                $nusetaIds->assignForNewMember($member);
            }

            /*
             * Assign the selected role or default MEMBER role.
             */

            if (! empty($data['role_id'])) {
                $role = Role::query()
                    ->where('guard_name', 'web')
                    ->findOrFail($data['role_id']);

                $member->assignRole($role);
            } else {
                $memberRole = Role::query()
                    ->where('guard_name', 'web')
                    ->where('name', 'MEMBER')
                    ->firstOrFail();

                $member->assignRole($memberRole);
            }

            return $member;
        });

        return redirect()
            ->route('admin.access.members.index')
            ->with(
                'status',
                'Account created for '.$member->name.
                '. NUSETA ID: '.$member->nuseta_id.
                '. The member must use Forgot Password and verify their registered email or phone to set their password.'
            );
    }
}