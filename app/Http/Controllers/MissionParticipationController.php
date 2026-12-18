<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionRegistration;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class MissionParticipationController extends Controller
{
    /**
     * Display available missions to the logged-in member.
     */
    public function index(Request $request): View
    {
        $missions = Mission::query()
            ->where('is_active', true)
            ->where('registration_open', true)
            ->with([
                'registrations' => fn ($query) => $query
                    ->where('user_id', $request->user()->getKey())
                    ->with('days')
            ])
            ->orderBy('starts_on')
            ->get();

        return view('pages.mission-participation', [
            'missions' => $missions,
        ]);
    }

    /**
     * Display the member's mission registration form.
     */
    public function create(Request $request, Mission $mission): View
    {
        abort_unless($mission->is_active && $mission->registration_open, 404);

        $registration = $mission->registrations()
            ->where('user_id', $request->user()->getKey())
            ->with('days')
            ->first();

        return view('pages.mission-participation-form', [
            'mission' => $mission,
            'missionDays' => CarbonPeriod::create(
                $mission->starts_on,
                $mission->ends_on
            ),
            'registration' => $registration,
            'selectedDays' => $registration?->days
                ->keyBy(fn ($day) => $day->mission_date->toDateString()) ?? collect(),
            'participant' => $request->user(),
            'isAdminRegistration' => false,
        ]);
    }

 public function store(Request $request, Mission $mission): RedirectResponse
{
    abort_unless($mission->is_active && $mission->registration_open, 404);

    return $this->saveRegistration(
        $request,
        $mission,
        $request->user(),
        false
    );
}

/**
 * Return available missions for the selected member.
 * This endpoint is loaded only when the admin opens the registration popup.
 */
public function adminCreate(User $user)
{
    $missions = Mission::query()
        ->where('is_active', true)
        ->where('registration_open', true)
        ->orderBy('starts_on')
        ->get(['id', 'name', 'starts_on', 'ends_on']);

    return response()->json([
        'member' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'nuseta_id' => $user->nuseta_id,
        ],
        'missions' => $missions->map(fn ($mission) => [
            'id' => $mission->id,
            'name' => $mission->name,
            'starts_on' => $mission->starts_on->format('d M Y'),
            'ends_on' => $mission->ends_on->format('d M Y'),
            'url' => route('admin.access.members.missions.form', [
                'user' => $user->id,
                'mission' => $mission->id,
            ]),
        ]),
    ]);
}

/**
 * Load the existing participation form for the selected member.
 */
public function adminForm(User $user, Mission $mission): View
{
    abort_unless($mission->is_active && $mission->registration_open, 404);

    $registration = $mission->registrations()
        ->where('user_id', $user->getKey())
        ->with('days')
        ->first();

    return view('pages.mission-participation-form', [
        'mission' => $mission,
        'missionDays' => CarbonPeriod::create(
            $mission->starts_on,
            $mission->ends_on
        ),
        'registration' => $registration,
        'selectedDays' => $registration?->days
            ->keyBy(fn ($day) => $day->mission_date->toDateString())
            ?? collect(),

        // Additional variables used by the shared form.
        'targetUser' => $user,
        'adminRegistration' => true,
    ]);
}

/**
 * Save a mission registration on behalf of a selected member.
 */
public function adminStore(
    Request $request,
    User $user,
    Mission $mission
): RedirectResponse {
    abort_unless($mission->is_active && $mission->registration_open, 404);

    return $this->saveRegistration(
        $request,
        $mission,
        $user,
        true
    );
}

/**
 * Shared validation and persistence for member and admin registration.
 */
private function saveRegistration(
    Request $request,
    Mission $mission,
    User $user,
    bool $adminRegistration
): RedirectResponse {
    $validator = Validator::make($request->all(), [
        'leaves_at' => [
            'required',
            'date_format:Y-m-d\TH:i',
            'after_or_equal:' . $mission->starts_on->toDateString(),
        ],
        'days' => ['nullable', 'array'],
        'days.*' => ['array'],
        'days.*.present' => ['nullable', 'boolean'],
        'days.*.door_to_door' => ['nullable', 'boolean'],
    ]);

    $validator->after(function ($validator) use ($request, $mission) {
        $days = $request->input('days', []);

        if (! is_array($days)) {
            $validator->errors()->add(
                'days',
                'Select the mission days you will attend.'
            );

            return;
        }

        $selectedCount = 0;
        $start = $mission->starts_on->toDateString();
        $end = $mission->ends_on->toDateString();
        $lastPresentDate = null;

        foreach ($days as $date => $availability) {
            $dateString = (string) $date;

            $dateIsValid = Carbon::hasFormat($dateString, 'Y-m-d')
                && checkdate(
                    (int) substr($dateString, 5, 2),
                    (int) substr($dateString, 8, 2),
                    (int) substr($dateString, 0, 4)
                );

            if (! is_array($availability) || ! $dateIsValid) {
                $validator->errors()->add(
                    'days',
                    'One or more selected mission dates are invalid.'
                );

                continue;
            }

            if ($dateString < $start || $dateString > $end) {
                $validator->errors()->add(
                    'days',
                    'Select dates within the mission schedule.'
                );

                continue;
            }

            $present = filter_var(
                $availability['present'] ?? false,
                FILTER_VALIDATE_BOOLEAN
            );

            $doorToDoor = filter_var(
                $availability['door_to_door'] ?? false,
                FILTER_VALIDATE_BOOLEAN
            );

            if ($doorToDoor && ! $present) {
                $validator->errors()->add(
                    'days',
                    'Door-to-door availability requires presence on that date.'
                );
            }

            if ($present) {
                $selectedCount++;
                $lastPresentDate = $lastPresentDate === null
                    ? $dateString
                    : max($lastPresentDate, $dateString);
            }
        }

        if ($selectedCount === 0) {
            $validator->errors()->add(
                'days',
                'Choose at least one day when the member will be present on the mission ground.'
            );
        }

        $leavesAt = $request->input('leaves_at');

        if (
            $lastPresentDate !== null
            && is_string($leavesAt)
            && ! $validator->errors()->has('leaves_at')
        ) {
            if (Carbon::parse($leavesAt)->toDateString() < $lastPresentDate) {
                $validator->errors()->add(
                    'leaves_at',
                    'The planned departure cannot be before the last attendance date.'
                );
            }
        }
    });

    $data = $validator->validate();

    $attendingDays = [];

    foreach (($data['days'] ?? []) as $date => $availability) {
        $present = filter_var(
            $availability['present'] ?? false,
            FILTER_VALIDATE_BOOLEAN
        );

        if ($present) {
            $attendingDays[] = [
                'mission_date' => $date,
                'is_present' => true,
                'available_for_door_to_door' => filter_var(
                    $availability['door_to_door'] ?? false,
                    FILTER_VALIDATE_BOOLEAN
                ),
            ];
        }
    }

    DB::transaction(function () use (
        $mission,
        $user,
        $data,
        $attendingDays
    ) {
        $registration = MissionRegistration::query()->updateOrCreate(
            [
                'mission_id' => $mission->getKey(),
                'user_id' => $user->getKey(),
            ],
            [
                'leaves_at' => Carbon::createFromFormat(
                    'Y-m-d\TH:i',
                    $data['leaves_at']
                ),
            ]
        );

        $registration->days()->delete();
        $registration->days()->createMany($attendingDays);
    });

    if ($adminRegistration) {
        return redirect()
            ->route('admin.access.members.index')
            ->with(
                'status',
                $user->name . "'s attendance for " . $mission->name . " has been saved."
            );
    }

    return redirect()
        ->route('member.missions.register', $mission)
        ->with(
            'status',
            'Your mission attendance and availability have been saved.'
        );
}




   
}
