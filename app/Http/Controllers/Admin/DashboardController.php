<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\City;
use App\Models\Dealer;
use App\Models\District;
use App\Models\Lead;
use App\Models\LoanApplication;
use App\Models\State;
use App\Models\UsedListing;
use App\Models\User;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'customers' => User::customers()->count(),
                'staff' => User::staff()->count(),
                'brands' => Brand::count(),
                'states' => State::count(),
                'districts' => District::count(),
                'cities' => City::count(),
            ],
            // The same counts the sidebar badges show, surfaced as the work
            // waiting on the team right now.
            'waiting' => [
                'listings' => UsedListing::pendingReview()->count(),
                'leads' => Lead::unassigned()->count(),
                'loans' => LoanApplication::whereIn('status', ['submitted', 'docs_pending'])->count(),
                'dealers' => Dealer::where('verification_status', 'pending')->count(),
            ],
            'recentUsers' => User::latest()->take(8)->get(),
            'recentActivity' => Activity::with('causer')->latest()->take(10)->get(),
        ]);
    }
}
