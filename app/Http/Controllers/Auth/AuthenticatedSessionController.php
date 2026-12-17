<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LegacyMemberLookupService;
use App\Services\NusetaIdService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request, LegacyMemberLookupService $legacyLookup, NusetaIdService $nusetaIds): RedirectResponse
    {
        $credentials = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $identifier = trim($credentials['identifier']);

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = User::query()->whereRaw('LOWER(email) = ?', [Str::lower($identifier)])->first();
        } else {
            $phoneVariants = $legacyLookup->mobileVariants($identifier);
            $matches = $phoneVariants === []
                ? collect()
                : User::query()->whereIn('phone', $phoneVariants)->limit(2)->get();
            $user = $matches->count() === 1 ? $matches->first() : null;
        }

        if (! $user instanceof User || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['identifier' => 'These details do not match an account.'])
                ->onlyInput('identifier');
        }

        $nusetaIds->assignForExistingMember($user);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
