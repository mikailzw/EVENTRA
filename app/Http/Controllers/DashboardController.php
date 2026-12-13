<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the EVENTRA schedule dashboard overview.
     */
    public function index(): View
    {
        $today = now()->toDateString();

        $totalActivities = Activity::query()->count();

        $todayActivitiesCount = Activity::query()
            ->whereDate('activity_date', $today)
            ->count();

        $upcomingActivitiesCount = Activity::query()
            ->where('status', Activity::STATUS_AKAN_DATANG)
            ->count();

        $completedActivitiesCount = Activity::query()
            ->where('status', Activity::STATUS_SELESAI)
            ->count();

        $nearestActivities = Activity::query()
            ->with('category')
            ->whereDate('activity_date', '>=', $today)
            ->whereIn('status', [Activity::STATUS_AKAN_DATANG, Activity::STATUS_BERLANGSUNG])
            ->orderBy('activity_date')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        $recentActivities = Activity::query()
            ->with('category')
            ->latest('id')
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'totalActivities',
            'todayActivitiesCount',
            'upcomingActivitiesCount',
            'completedActivitiesCount',
            'nearestActivities',
            'recentActivities'
        ));
    }
}
