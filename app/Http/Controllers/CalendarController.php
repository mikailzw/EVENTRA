<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    /**
     * Display the monthly activity calendar.
     */
    public function index(Request $request): View
    {
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }

        if ($year < 2000 || $year > 2100) {
            $year = now()->year;
        }

        $currentMonth = CarbonImmutable::create($year, $month, 1);
        $prevMonth = $currentMonth->subMonth();
        $nextMonth = $currentMonth->addMonth();

        $startOfGrid = $currentMonth->startOfWeek(CarbonImmutable::MONDAY);
        $endOfGrid = $currentMonth->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);

        $activities = Activity::query()
            ->with('category')
            ->whereBetween('activity_date', [
                $currentMonth->startOfMonth()->toDateString(),
                $currentMonth->endOfMonth()->toDateString(),
            ])
            ->orderBy('activity_date')
            ->orderBy('start_time')
            ->get();

        $activitiesByDate = $activities->groupBy(fn (Activity $activity) => $activity->activity_date->toDateString());

        $calendarPayload = $activitiesByDate->map(function ($dayActivities) {
            return $dayActivities->map(fn (Activity $activity) => [
                'id' => $activity->id,
                'code' => $activity->code,
                'name' => $activity->name,
                'category' => $activity->category?->name ?? '-',
                'date_label' => $activity->activity_date->translatedFormat('d F Y'),
                'time' => $activity->formatted_start_time.' - '.$activity->formatted_end_time,
                'location' => $activity->location,
                'person_in_charge' => $activity->person_in_charge,
                'status' => $activity->status,
                'description' => $activity->description,
                'show_url' => route('activities.show', $activity),
                'edit_url' => route('activities.edit', $activity),
            ])->values();
        });

        $days = [];
        $cursor = $startOfGrid;
        while ($cursor <= $endOfGrid) {
            $days[] = $cursor;
            $cursor = $cursor->addDay();
        }

        $selectedDate = $request->query('selected_date');
        if (! $selectedDate || ! str_starts_with($selectedDate, $currentMonth->format('Y-m'))) {
            $todayStr = now()->toDateString();
            $selectedDate = str_starts_with($todayStr, $currentMonth->format('Y-m'))
                ? $todayStr
                : ($activities->first()?->activity_date->toDateString() ?? $currentMonth->toDateString());
        }

        return view('calendar.index', compact(
            'currentMonth',
            'prevMonth',
            'nextMonth',
            'days',
            'activitiesByDate',
            'calendarPayload',
            'selectedDate'
        ));
    }
}
