<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionGroupingRound;
use App\Models\MissionRegistrationDay;
use App\Services\MissionGroupingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class MissionGroupingController extends Controller
{
    public function index(): View
    {
        $rounds = MissionGroupingRound::query()
            ->with(['mission', 'creator'])
            ->withCount('members', 'groups')
            ->latest()
            ->paginate(15);

        return view('pages.admin-mission-groupings', compact('rounds'));
    }

    public function create(): View
    {
        $missions = Mission::query()
            ->where('is_active', true)
            ->orderByDesc('starts_on')
            ->get();

        return view('pages.admin-mission-groupings-create', compact('missions'));
    }

    public function generate(
        Request $request,
        MissionGroupingService $groupingService
    ): RedirectResponse {
        $data = $request->validate([
            'mission_id' => ['required', 'integer', 'exists:missions,id'],
            'mission_date' => ['required', 'date'],
            'group_size' => ['required', 'integer', 'min:1', 'max:50'],
            'mode' => ['required', 'in:random,gender,gender_campus'],
        ]);

        $mission = Mission::query()->findOrFail($data['mission_id']);

        if (
            $data['mission_date'] < $mission->starts_on->toDateString()
            || $data['mission_date'] > $mission->ends_on->toDateString()
        ) {
            throw ValidationException::withMessages([
                'mission_date' => 'Choose a date within the mission schedule.',
            ]);
        }

        $eligibleDays = MissionRegistrationDay::query()
            ->whereDate('mission_date', $data['mission_date'])
            ->where('is_present', true)
            ->where('available_for_door_to_door', true)
            ->whereHas('registration', function ($query) use ($mission) {
                $query->where('mission_id', $mission->id);
            })
            ->with('registration.user')
            ->get();

        $members = $eligibleDays
            ->map(function ($day) {
                $user = $day->registration?->user;

                if (! $user) {
                    return null;
                }

                return [
                    'user_id' => $user->id,
                    'gender' => $user->gender,
                    'campus' => $user->institution,
                ];
            })
            ->filter()
            ->values()
            ->all();

        if (count($members) === 0) {
            throw ValidationException::withMessages([
                'mission_date' => 'No members have confirmed both attendance and door-to-door availability for this date.',
            ]);
        }

        try {
            $result = $groupingService->generate(
                (int) $mission->id,
                $data['mission_date'],
                (int) $data['group_size'],
                $data['mode'],
                $members
            );

            $expectedIds = collect($members)
                ->pluck('user_id')
                ->map(fn ($id) => (string) $id)
                ->sort()
                ->values()
                ->all();

            $returnedIds = collect($result['groups'])
                ->flatMap(function ($group) {
                    if (! is_array($group) || ! isset($group['members']) || ! is_array($group['members'])) {
                        throw new \RuntimeException('The grouping API returned an invalid group.');
                    }

                    return $group['members'];
                })
                ->map(fn ($id) => (string) $id)
                ->sort()
                ->values()
                ->all();

            if (
                count($returnedIds) !== count(array_unique($returnedIds))
                || $expectedIds !== $returnedIds
            ) {
                throw new \RuntimeException(
                    'The generated groups did not contain every eligible member exactly once.'
                );
            }

            $round = DB::transaction(function () use ($mission, $data, $result, $request) {
                $round = MissionGroupingRound::query()->create([
                    'mission_id' => $mission->id,
                    'mission_date' => $data['mission_date'],
                    'group_size' => $data['group_size'],
                    'mode' => $data['mode'],
                    'status' => 'draft',
                    'created_by' => $request->user()->id,
                ]);

                foreach ($result['groups'] as $index => $generatedGroup) {
                    $group = $round->groups()->create([
                        'name' => $generatedGroup['name'] ?? 'Group ' . ($index + 1),
                        'sort_order' => $index + 1,
                    ]);

                    foreach ($generatedGroup['members'] as $userId) {
                        $group->members()->create([
                            'grouping_round_id' => $round->id,
                            'user_id' => $userId,
                        ]);
                    }
                }

                return $round;
            });

            return redirect()
                ->route('admin.mission-groupings.show', $round)
                ->with('status', 'Groups generated and saved as a draft. Review them before publishing.');

        } catch (Throwable $exception) {
            Log::error('Mission grouping failed', [
                'mission_id' => $mission->id,
                'mission_date' => $data['mission_date'],
                'error' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'grouping' => 'Grouping could not be completed: ' . $exception->getMessage(),
                ]);
        }
    }

    public function show(MissionGroupingRound $round): View
    {
        $round->load([
            'mission',
            'creator',
            'groups.leader',
            'groups.members.user',
        ]);

        return view('pages.admin-mission-groupings-show', compact('round'));
    }

    public function publish(MissionGroupingRound $round): RedirectResponse
    {
        if ($round->status !== 'draft') {
            return back()->withErrors([
                'grouping' => 'Only draft grouping rounds can be published.',
            ]);
        }

        if (! $round->groups()->exists()) {
            return back()->withErrors([
                'grouping' => 'There are no groups to publish.',
            ]);
        }

        $round->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return redirect()
            ->route('admin.mission-groupings.show', $round)
            ->with('status', 'Grouping round published successfully.');
    }

    public function destroy(MissionGroupingRound $round): RedirectResponse
{
    $missionName = $round->mission?->name ?? 'Mission';

    DB::transaction(function () use ($round) {
        $round->delete();
    });

    return redirect()
        ->route('admin.mission-groupings.index')
        ->with('status', 'Grouping for '.$missionName.' on '.$round->mission_date->format('d M Y').' has been deleted.');
}

}
