@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Jadwal')
@section('page-subtitle', 'Ringkasan agenda dan jadwal kegiatan EVENTRA')

@section('content')
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <!-- Total Kegiatan -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Kegiatan</span>
                <span class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-bold text-slate-900">{{ number_format($totalActivities) }}</div>
            <p class="text-xs text-slate-500 mt-1">Seluruh kegiatan terjadwal</p>
        </div>

        <!-- Kegiatan Hari Ini -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kegiatan Hari Ini</span>
                <span class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-bold text-slate-900">{{ number_format($todayActivitiesCount) }}</div>
            <p class="text-xs text-slate-500 mt-1">{{ now()->translatedFormat('d F Y') }}</p>
        </div>

        <!-- Kegiatan Mendatang -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kegiatan Mendatang</span>
                <span class="w-9 h-9 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-bold text-indigo-700">{{ number_format($upcomingActivitiesCount) }}</div>
            <p class="text-xs text-slate-500 mt-1">Berstatus Akan Datang</p>
        </div>

        <!-- Kegiatan Selesai -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kegiatan Selesai</span>
                <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-bold text-emerald-700">{{ number_format($completedActivitiesCount) }}</div>
            <p class="text-xs text-slate-500 mt-1">Telah terlaksana</p>
        </div>
    </div>

    <!-- Main Grid: Jadwal Terdekat & Daftar Kegiatan Terbaru -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Daftar Kegiatan Terbaru -->
        <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Daftar Kegiatan Terbaru</h2>
                    <p class="text-xs text-slate-500">Kegiatan yang paling baru ditambahkan ke sistem</p>
                </div>
                <a href="{{ route('activities.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Kode</th>
                            <th class="px-5 py-3 font-semibold">Nama Kegiatan</th>
                            <th class="px-5 py-3 font-semibold">Tanggal &amp; Waktu</th>
                            <th class="px-5 py-3 font-semibold">Lokasi</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentActivities as $activity)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-mono text-xs text-slate-600 whitespace-nowrap">{{ $activity->code }}</td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('activities.show', $activity) }}" class="font-medium text-slate-900 hover:text-indigo-600">
                                        {{ $activity->name }}
                                    </a>
                                    <div class="text-xs text-slate-500">{{ $activity->category?->name ?? '-' }} &bull; PJ: {{ $activity->person_in_charge }}</div>
                                </td>
                                <td class="px-5 py-3 text-slate-700 whitespace-nowrap">
                                    <div class="font-medium">{{ $activity->activity_date->format('d M Y') }}</div>
                                    <div class="text-xs text-slate-500">{{ $activity->formatted_start_time }} - {{ $activity->formatted_end_time }}</div>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ $activity->location }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <x-status-badge :status="$activity->status" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada data kegiatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Jadwal Kegiatan Terdekat -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Jadwal Kegiatan Terdekat</h2>
                    <p class="text-xs text-slate-500">Agenda aktif mulai hari ini</p>
                </div>
                <a href="{{ route('calendar.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                    Kalender &rarr;
                </a>
            </div>
            <div class="p-4 divide-y divide-slate-100 flex-1">
                @forelse ($nearestActivities as $activity)
                    <a href="{{ route('activities.show', $activity) }}" class="block py-3 first:pt-1 last:pb-1 hover:bg-slate-50/70 rounded-lg px-2 -mx-2 transition">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-xs font-semibold text-indigo-600">
                                {{ $activity->activity_date->format('d M Y') }} &bull; {{ $activity->formatted_start_time }} - {{ $activity->formatted_end_time }}
                            </span>
                            <x-status-badge :status="$activity->status" />
                        </div>
                        <div class="mt-1 text-sm font-semibold text-slate-900">{{ $activity->name }}</div>
                        <div class="mt-1 text-xs text-slate-500 flex items-center gap-2">
                            <span>{{ $activity->category?->name ?? '-' }}</span>
                            <span>&bull;</span>
                            <span>{{ $activity->location }}</span>
                        </div>
                    </a>
                @empty
                    <div class="py-10 text-center text-sm text-slate-500">
                        Tidak ada jadwal kegiatan terdekat.
                    </div>
                @endforelse
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-200">
                <a href="{{ route('activities.create') }}"
                   class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Kegiatan Baru</span>
                </a>
            </div>
        </div>
    </div>
@endsection
