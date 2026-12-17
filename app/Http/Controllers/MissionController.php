<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MissionController extends Controller
{
    public function index(): View
    {
        return view('pages.admin-missions', [
            'missions' => Mission::query()->orderByDesc('starts_on')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('pages.admin-missions-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'scope' => ['required', 'in:national,chapter'],
            'chapter' => ['required_if:scope,chapter', 'nullable', 'string', 'max:160'],
            'theme' => ['required', 'string', 'max:220'],
            'location' => ['required', 'string', 'max:180'],
            'slogan' => ['nullable', 'string', 'max:220'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after_or_equal:starts_on'],
            'is_active' => ['sometimes', 'boolean'],
            'registration_open' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['registration_open'] = $request->boolean('registration_open');
        $data['created_by'] = $request->user()->getKey();
        $mission = Mission::query()->create($data);

        return redirect()->route('admin.missions.index')
            ->with('status', 'Mission "'.$mission->name.'" has been created.');
    }

    public function toggleActivation(Mission $mission): RedirectResponse
    {
        $mission->update(['is_active' => ! $mission->is_active]);

        return redirect()->route('admin.missions.index')
            ->with('status', 'Mission "'.$mission->name.'" is now '.($mission->is_active ? 'active.' : 'inactive.'));
    }
}
