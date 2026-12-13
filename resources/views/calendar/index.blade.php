@extends('layouts.app')

@section('title', 'Kalender Kegiatan')
@section('page-title', 'Kalender Kegiatan')
@section('page-subtitle', 'Tampilan kalender bulanan untuk memantau agenda kegiatan berdasarkan tanggal')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Monthly Calendar Grid -->
        <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <!-- Calendar Header -->
            <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">{{ $currentMonth->translatedFormat('F Y') }}</h2>
                    <p class="text-xs text-slate-500">Klik tanggal untuk melihat detail kegiatan</p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('calendar.index', ['month' => $prevMonth->month, 'year' => $prevMonth->year]) }}"
                       class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        &larr; Sebelumnya
                    </a>
                    <a href="{{ route('calendar.index', ['month' => now()->month, 'year' => now()->year]) }}"
                       class="rounded-lg bg-indigo-50 border border-indigo-200 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100 transition">
                        Bulan Ini
                    </a>
                    <a href="{{ route('calendar.index', ['month' => $nextMonth->month, 'year' => $nextMonth->year]) }}"
                       class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Berikutnya &rarr;
                    </a>
                </div>
            </div>

            <!-- Day Names -->
            <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-200 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                <div class="py-2.5">Sen</div>
                <div class="py-2.5">Sel</div>
                <div class="py-2.5">Rab</div>
                <div class="py-2.5">Kam</div>
                <div class="py-2.5">Jum</div>
                <div class="py-2.5">Sab</div>
                <div class="py-2.5">Min</div>
            </div>

            <!-- Calendar Cells -->
            <div class="grid grid-cols-7 divide-x divide-y divide-slate-100">
                @foreach ($days as $day)
                    @php
                        $dateKey = $day->toDateString();
                        $isCurrentMonth = $day->month === $currentMonth->month;
                        $isToday = $dateKey === now()->toDateString();
                        $dayActivities = $activitiesByDate->get($dateKey, collect());
                        $hasActivities = $dayActivities->isNotEmpty();
                    @endphp
                    <button type="button"
                            data-date="{{ $dateKey }}"
                            onclick="selectCalendarDate('{{ $dateKey }}')"
                            class="calendar-day-btn min-h-24 p-2 text-left flex flex-col justify-between transition hover:bg-indigo-50/50 cursor-pointer {{ $isCurrentMonth ? 'bg-white' : 'bg-slate-50/60 text-slate-400' }} {{ $selectedDate === $dateKey ? 'ring-2 ring-inset ring-indigo-600 bg-indigo-50/40' : '' }}">
                        <div class="flex items-center justify-between w-full">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-semibold {{ $isToday ? 'bg-indigo-600 text-white' : ($isCurrentMonth ? 'text-slate-800' : 'text-slate-400') }}">
                                {{ $day->day }}
                            </span>
                            @if ($hasActivities)
                                <span class="inline-flex items-center gap-1 rounded-full bg-indigo-100 px-1.5 py-0.5 text-[10px] font-bold text-indigo-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                                    {{ $dayActivities->count() }}
                                </span>
                            @endif
                        </div>

                        @if ($hasActivities)
                            <div class="mt-1.5 space-y-1 w-full">
                                @foreach ($dayActivities->take(2) as $act)
                                    <div class="truncate rounded px-1.5 py-0.5 text-[10px] font-medium bg-indigo-50 text-indigo-800 border border-indigo-100">
                                        {{ $act->formatted_start_time }} {{ $act->name }}
                                    </div>
                                @endforeach
                                @if ($dayActivities->count() > 2)
                                    <div class="text-[10px] font-medium text-indigo-600 pl-1">
                                        +{{ $dayActivities->count() - 2 }} lainnya
                                    </div>
                                @endif
                            </div>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Selected Date Detail Panel -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-2">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Detail Tanggal</div>
                    <h3 id="selected-date-heading" class="text-base font-bold text-slate-900 mt-0.5">
                        {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}
                    </h3>
                </div>
                <a id="add-activity-for-date"
                   href="{{ route('activities.create', ['date' => $selectedDate]) }}"
                   class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700 transition">
                    + Tambah
                </a>
            </div>

            <div id="selected-date-activities" class="p-4 space-y-3 flex-1 overflow-y-auto">
                <!-- Populated by JS -->
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const activitiesMap = @json($calendarPayload);
        const createBaseUrl = @json(route('activities.create'));
        const listContainer = document.getElementById('selected-date-activities');
        const headingEl = document.getElementById('selected-date-heading');
        const addBtn = document.getElementById('add-activity-for-date');

        const statusClasses = {
            'Akan Datang': 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            'Berlangsung': 'bg-amber-50 text-amber-700 ring-amber-200',
            'Selesai': 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'Dibatalkan': 'bg-rose-50 text-rose-700 ring-rose-200',
        };

        function formatDateHeading(dateStr) {
            const parts = dateStr.split('-');
            if (parts.length !== 3) return dateStr;
            const date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            return date.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        window.selectCalendarDate = function (dateStr) {
            document.querySelectorAll('.calendar-day-btn').forEach(function (btn) {
                if (btn.dataset.date === dateStr) {
                    btn.classList.add('ring-2', 'ring-inset', 'ring-indigo-600', 'bg-indigo-50/40');
                } else {
                    btn.classList.remove('ring-2', 'ring-inset', 'ring-indigo-600', 'bg-indigo-50/40');
                }
            });

            if (headingEl) {
                headingEl.textContent = formatDateHeading(dateStr);
            }

            if (addBtn) {
                addBtn.href = `${createBaseUrl}?date=${encodeURIComponent(dateStr)}`;
            }

            if (!listContainer) return;

            const items = activitiesMap[dateStr] || [];
            if (items.length === 0) {
                listContainer.innerHTML = `
                    <div class="py-10 text-center">
                        <div class="text-sm font-medium text-slate-600">Tidak ada kegiatan pada tanggal ini.</div>
                        <p class="text-xs text-slate-400 mt-1">Klik tombol "+ Tambah" untuk menjadwalkan kegiatan.</p>
                    </div>
                `;
                return;
            }

            listContainer.innerHTML = items.map(function (item) {
                const badgeClass = statusClasses[item.status] || 'bg-slate-100 text-slate-700 ring-slate-200';
                return `
                    <div class="rounded-xl border border-slate-200 p-4 hover:border-indigo-300 transition bg-slate-50/40">
                        <div class="flex items-start justify-between gap-2">
                            <span class="font-mono text-[11px] font-semibold text-slate-500">${escapeHtml(item.code)}</span>
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset ${badgeClass}">
                                ${escapeHtml(item.status)}
                            </span>
                        </div>
                        <h4 class="mt-1.5 text-sm font-bold text-slate-900">${escapeHtml(item.name)}</h4>
                        <div class="mt-2 space-y-1 text-xs text-slate-600">
                            <div><span class="font-medium text-slate-700">Waktu:</span> ${escapeHtml(item.time)} WIB</div>
                            <div><span class="font-medium text-slate-700">Kategori:</span> ${escapeHtml(item.category)}</div>
                            <div><span class="font-medium text-slate-700">Lokasi:</span> ${escapeHtml(item.location)}</div>
                            <div><span class="font-medium text-slate-700">PJ:</span> ${escapeHtml(item.person_in_charge)}</div>
                        </div>
                        <div class="mt-3 pt-2.5 border-t border-slate-200 flex items-center gap-2">
                            <a href="${escapeHtml(item.show_url)}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">Lihat Detail</a>
                            <span class="text-slate-300">&bull;</span>
                            <a href="${escapeHtml(item.edit_url)}" class="text-xs font-semibold text-amber-600 hover:text-amber-800 hover:underline">Edit</a>
                        </div>
                    </div>
                `;
            }).join('');
        };

        selectCalendarDate(@json($selectedDate));
    })();
</script>
@endpush
