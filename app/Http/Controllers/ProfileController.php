<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function editPassword(Request $request): View
    {
        return view('auth.password-change', ['user' => $request->user()]);
    }

    public function edit(Request $request): View
    {
        return view('auth.profile', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'in:Mr.,Ms.,Mrs.,Prof,Dr.,Pastor,Reverend'],
            'current_location' => ['required', 'string', 'max:160'],
            'gender' => ['required', 'in:MALE,FEMALE'],
            'membership_type' => ['required', 'in:STUDENT,EX-STUDENT,ASSOCIATE,AFFILIATE'],
            'institution' => ['nullable', 'string', 'max:255', 'required_if:membership_type,STUDENT'],
            'region' => ['exclude_if:membership_type,STUDENT', 'required', 'in:NAKURU,NAIROBI'],
            'whatsapp_same_as_phone' => ['sometimes', 'boolean'],
            'whatsapp_phone' => ['exclude_if:whatsapp_same_as_phone,1', 'nullable', 'string', 'regex:/^[0-9+() -]{7,32}$/'],
        ];

        if ($user->password_setup_required) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        } elseif ($request->filled('password')) {
            $rules['current_password'] = ['required', 'current_password'];
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        $validated = $request->validate($rules);

        $validated['whatsapp_phone'] = ($validated['whatsapp_same_as_phone'] ?? false)
            ? $user->phone
            : ($validated['whatsapp_phone'] ?? null);
        unset($validated['whatsapp_same_as_phone'], $validated['current_password'], $validated['password_confirmation']);

        if (array_key_exists('password', $validated)) {
            $validated['password_setup_required'] = false;
        }

        $user->update($validated);

        return redirect()->route('profile.edit')->with('status', 'Your profile has been updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();
        $rules = [
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        if (! $user->password_setup_required) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $validated = $request->validate($rules);
        $user->password = $validated['password'];
        $user->password_setup_required = false;
        $user->save();

        return back()->with('status', 'Your password has been updated.');
    }
}
