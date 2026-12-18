<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MissionController extends Controller
{
    public function index(): View
    {
        return view('pages.admin-missions', [
            'missions' => Mission::query()
                ->orderByDesc('starts_on')
                ->paginate(12),
        ]);
    }

    /**
     * Return registered members and daily attendance statistics
     * for the selected mission.
     */
    public function registrations(Mission $mission): JsonResponse
    {
        $registrations = $mission->registrations()
            ->with([
                'user:id,name,gender,institution',
                'days',
            ])
            ->get();

        // Registered members, including all their registered dates.
        $members = $registrations
            ->filter(fn ($registration) => $registration->user !== null)
            ->map(function ($registration) {
                $user = $registration->user;

                $dates = $registration->days
                    ->filter(fn ($day) => $day->is_present)
                    ->sortBy('mission_date')
                    ->map(fn ($day) => $day->mission_date->format('d M Y'))
                    ->unique()
                    ->values();

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'gender' => $user->gender ?: 'Not specified',
                    'campus' => $user->institution ?: 'Not specified',
                    'dates' => $dates,
                ];
            })
            ->values();

        // Collect confirmed attendance records by mission date.
        $dailyRecords = $registrations
            ->flatMap(function ($registration) {
                if (! $registration->user) {
                    return [];
                }

                return $registration->days
                    ->filter(fn ($day) => $day->is_present)
                    ->map(function ($day) use ($registration) {
                        return [
                            'date' => $day->mission_date->format('Y-m-d'),
                            'user_id' => $registration->user->id,
                            'gender' => strtolower(trim((string) $registration->user->gender)),
                            'door_to_door' => (bool) $day->available_for_door_to_door,
                        ];
                    });
            })
            ->groupBy('date');

        // One summary row per date.
        $dailySummary = $dailyRecords
            ->map(function ($records, $date) {
                // Count each member only once per date.
                $records = $records->unique('user_id')->values();

                return [
                    'date' => $date,
                    'formatted_date' => \Carbon\Carbon::parse($date)->format('d M Y'),
                    'present' => $records->count(),
                    'door_to_door' => $records
                        ->where('door_to_door', true)
                        ->count(),
                    'male' => $records
                        ->where('gender', 'male')
                        ->count(),
                    'female' => $records
                        ->where('gender', 'female')
                        ->count(),
                ];
            })
            ->sortKeys()
            ->values();

        return response()->json([
            'mission' => [
                'id' => $mission->id,
                'name' => $mission->name,
                'starts_on' => $mission->starts_on->format('d M Y'),
                'ends_on' => $mission->ends_on->format('d M Y'),
            ],
            'total_registered' => $members->count(),
            'members' => $members,
            'daily_summary' => $dailySummary,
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
