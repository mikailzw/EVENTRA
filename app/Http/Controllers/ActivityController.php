<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ActivityController extends Controller
{
    /**
     * Display a listing of activities with search and filters.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $date = $request->query('date');
        $categoryId = $request->query('category_id');
        $status = $request->query('status');

        $likeOperator = DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $activities = Activity::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search, $likeOperator): void {
                $query->where(function ($subQuery) use ($search, $likeOperator): void {
                    $subQuery->where('code', $likeOperator, "%{$search}%")
                        ->orWhere('name', $likeOperator, "%{$search}%")
                        ->orWhere('location', $likeOperator, "%{$search}%")
                        ->orWhere('person_in_charge', $likeOperator, "%{$search}%")
                        ->orWhere('description', $likeOperator, "%{$search}%");
                });
            })
            ->when($date, fn ($query) => $query->whereDate('activity_date', $date))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('activity_date')
            ->orderBy('start_time')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();
        $statuses = Activity::STATUSES;

        return view('activities.index', compact(
            'activities',
            'categories',
            'statuses',
            'search',
            'date',
            'categoryId',
            'status'
        ));
    }

    /**
     * Show the form for creating a new activity.
     */
    public function create(Request $request): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $statuses = Activity::STATUSES;
        $defaultDate = $request->query('date', now()->toDateString());

        return view('activities.create', compact('categories', 'statuses', 'defaultDate'));
    }

    /**
     * Store a newly created activity in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateActivity($request);

        Activity::query()->create($validated);

        return redirect()->route('activities.index')
            ->with('success', 'Data kegiatan berhasil ditambahkan.');
    }

    /**
     * Display the specified activity.
     */
    public function show(Activity $activity): View
    {
        $activity->load('category');

        return view('activities.show', compact('activity'));
    }

    /**
     * Show the form for editing the specified activity.
     */
    public function edit(Activity $activity): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $statuses = Activity::STATUSES;

        return view('activities.edit', compact('activity', 'categories', 'statuses'));
    }

    /**
     * Update the specified activity in storage.
     */
    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $validated = $this->validateActivity($request, $activity);

        $activity->update($validated);

        return redirect()->route('activities.index')
            ->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    /**
     * Remove the specified activity from storage.
     */
    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->delete();

        return redirect()->route('activities.index')
            ->with('success', 'Data kegiatan berhasil dihapus.');
    }

    /**
     * Validate activity request payload for store and update.
     *
     * @return array<string, mixed>
     */
    private function validateActivity(Request $request, ?Activity $activity = null): array
    {
        $codeRule = Rule::unique('activities', 'code');
        if ($activity !== null) {
            $codeRule->ignore($activity->id);
        }

        return $request->validate([
            'code' => ['required', 'string', 'max:50', $codeRule],
            'name' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'activity_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['required', 'string', 'max:200'],
            'person_in_charge' => ['required', 'string', 'max:150'],
            'status' => ['required', Rule::in(Activity::STATUSES)],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'code.required' => 'Kode kegiatan wajib diisi.',
            'code.unique' => 'Kode kegiatan sudah terdaftar.',
            'name.required' => 'Nama kegiatan wajib diisi.',
            'category_id.required' => 'Kategori kegiatan wajib dipilih.',
            'category_id.exists' => 'Kategori kegiatan tidak valid.',
            'activity_date.required' => 'Tanggal kegiatan wajib diisi.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'start_time.date_format' => 'Format waktu mulai harus JJ:MM.',
            'end_time.required' => 'Waktu selesai wajib diisi.',
            'end_time.date_format' => 'Format waktu selesai harus JJ:MM.',
            'end_time.after' => 'Waktu selesai harus lebih akhir dari waktu mulai.',
            'location.required' => 'Lokasi kegiatan wajib diisi.',
            'person_in_charge.required' => 'Penanggung jawab wajib diisi.',
            'status.required' => 'Status kegiatan wajib dipilih.',
            'status.in' => 'Status kegiatan tidak valid.',
        ]);
    }
}
