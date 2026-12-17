<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('pages.dashboard', [
            'user' => $request->user(),
            'roles' => $request->user()->getRoleNames(),
            'activeMissions' => Mission::query()
                ->where('is_active', true)
                ->with(['registrations' => fn ($query) => $query
                    ->where('user_id', $request->user()->getKey())
                    ->with('days')])
                ->orderBy('starts_on')
                ->get(),
        ]);
    }
}
