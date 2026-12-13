<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display printable activity reports with date range, category, and status filters.
     */
    public function index(Request $request): View
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $categoryId = $request->query('category_id');
        $status = $request->query('status');

        $activities = Activity::query()
            ->with('category')
            ->when($startDate, fn ($query) => $query->whereDate('activity_date', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('activity_date', '<=', $endDate))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy('activity_date')
            ->orderBy('start_time')
            ->get();

        $totalActivities = $activities->count();
        $upcomingCount = $activities->where('status', Activity::STATUS_AKAN_DATANG)->count();
        $ongoingCount = $activities->where('status', Activity::STATUS_BERLANGSUNG)->count();
        $completedCount = $activities->where('status', Activity::STATUS_SELESAI)->count();
        $cancelledCount = $activities->where('status', Activity::STATUS_DIBATALKAN)->count();

        $categories = Category::query()->orderBy('name')->get();
        $statuses = Activity::STATUSES;

        return view('reports.index', compact(
            'activities',
            'categories',
            'statuses',
            'startDate',
            'endDate',
            'categoryId',
            'status',
            'totalActivities',
            'upcomingCount',
            'ongoingCount',
            'completedCount',
            'cancelledCount'
        ));
    }
}
