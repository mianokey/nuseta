<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionRegistration;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MissionParticipationController extends Controller
{
    public function index(Request $request): View
    {
        $missions = Mission::query()
            ->where('is_active', true)
            ->where('registration_open', true)
            ->with(['registrations' => fn ($query) => $query
                ->where('user_id', $request->user()->getKey())
                ->with('days')])
            ->orderBy('starts_on')
            ->get();

        return view('pages.mission-participation', ['missions' => $missions]);
    }

    public function create(Request $request, Mission $mission): View
    {
        abort_unless($mission->is_active && $mission->registration_open, 404);

        $registration = $mission->registrations()
            ->where('user_id', $request->user()->getKey())
            ->with('days')
            ->first();

        return view('pages.mission-participation-form', [
            'mission' => $mission,
            'missionDays' => CarbonPeriod::create($mission->starts_on, $mission->ends_on),
            'registration' => $registration,
            'selectedDays' => $registration?->days->keyBy(fn ($day) => $day->mission_date->toDateString()) ?? collect(),
        ]);
    }

    public function store(Request $request, Mission $mission): RedirectResponse
    {
        abort_unless($mission->is_active && $mission->registration_open, 404);

        $validator = Validator::make($request->all(), [
            'leaves_at' => ['required', 'date_format:Y-m-d\\TH:i', 'after_or_equal:'.$mission->starts_on->toDateString()],
            'days' => ['nullable', 'array'],
            'days.*' => ['array'],
            'days.*.present' => ['nullable', 'boolean'],
            'days.*.door_to_door' => ['nullable', 'boolean'],
        ]);

        $validator->after(function ($validator) use ($request, $mission): void {
            $days = $request->input('days', []);

            if (! is_array($days)) {
                $validator->errors()->add('days', 'Select the mission days you will attend.');

                return;
            }

            $selectedCount = 0;
            $start = $mission->starts_on->toDateString();
            $end = $mission->ends_on->toDateString();
            $lastPresentDate = null;

            foreach ($days as $date => $availability) {
                $dateString = (string) $date;
                $dateIsValid = Carbon::hasFormat($dateString, 'Y-m-d')
                    && checkdate((int) substr($dateString, 5, 2), (int) substr($dateString, 8, 2), (int) substr($dateString, 0, 4));

                if (! is_array($availability) || ! $dateIsValid) {
                    $validator->errors()->add('days', 'One or more selected mission dates are invalid.');

                    continue;
                }

                $date = $dateString;

                if ($date < $start || $date > $end) {
                    $validator->errors()->add('days', 'Select dates within the mission schedule.');

                    continue;
                }

                $present = filter_var($availability['present'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $doorToDoor = filter_var($availability['door_to_door'] ?? false, FILTER_VALIDATE_BOOLEAN);

                if ($doorToDoor && ! $present) {
                    $validator->errors()->add('days', 'Door-to-door availability requires you to be present on that date.');
                }

                if ($present) {
                    $selectedCount++;
                    $lastPresentDate = $lastPresentDate === null ? $date : max($lastPresentDate, $date);
                }
            }

            if ($selectedCount === 0) {
                $validator->errors()->add('days', 'Choose at least one day when you will be present on the mission ground.');
            }

            $leavesAt = $request->input('leaves_at');

            if ($lastPresentDate !== null && is_string($leavesAt) && ! $validator->errors()->has('leaves_at')) {
                if (Carbon::parse($leavesAt)->toDateString() < $lastPresentDate) {
                    $validator->errors()->add('leaves_at', 'Your planned departure cannot be before the last day you will attend.');
                }
            }
        });

        $data = $validator->validate();
        $attendingDays = [];

        foreach (($data['days'] ?? []) as $date => $availability) {
            $present = filter_var($availability['present'] ?? false, FILTER_VALIDATE_BOOLEAN);

            if ($present) {
                $attendingDays[] = [
                    'mission_date' => $date,
                    'is_present' => true,
                    'available_for_door_to_door' => filter_var($availability['door_to_door'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ];
            }
        }

        DB::transaction(function () use ($request, $mission, $data, $attendingDays): void {
            $registration = MissionRegistration::query()->updateOrCreate(
                [
                    'mission_id' => $mission->getKey(),
                    'user_id' => $request->user()->getKey(),
                ],
                ['leaves_at' => Carbon::createFromFormat('Y-m-d\\TH:i', $data['leaves_at'])]
            );

            $registration->days()->delete();
            $registration->days()->createMany($attendingDays);
        });

        return redirect()->route('member.missions.register', $mission)
            ->with('status', 'Your mission attendance and availability have been saved.');
    }
}
