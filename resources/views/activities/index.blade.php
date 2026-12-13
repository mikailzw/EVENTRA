@extends('layouts.app')

@section('title', 'Data Kegiatan')
@section('page-title', 'Data Kegiatan')
@section('page-subtitle', 'Kelola jadwal kegiatan, lokasi, penanggung jawab, dan status pelaksanaan')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        <!-- Search, Filters, and Action -->
        <div class="p-5 border-b border-slate-200 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <h2 class="text-base font-semibold text-slate-900">Daftar Jadwal Kegiatan</h2>
                <a href="{{ route('activities.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Kegiatan</span>
                </a>
            </div>

            <form method="GET" action="{{ route('activities.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode, nama, lokasi, atau PJ..."
                       class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">

                <input type="date" name="date" value="{{ $date }}"
                       class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">

                <select name="category_id"
                        class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>

                <select name="status"
                        class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $itemStatus)
                        <option value="{{ $itemStatus }}" @selected($status === $itemStatus)>{{ $itemStatus }}</option>
                    @endforeach
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition cursor-pointer">
                        Filter
                    </button>
                    @if ($search !== '' || $date || $categoryId || $status)
                        <a href="{{ route('activities.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Kode</th>
                        <th class="px-5 py-3 font-semibold">Nama Kegiatan</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Tanggal &amp; Waktu</th>
                        <th class="px-5 py-3 font-semibold">Lokasi</th>
                        <th class="px-5 py-3 font-semibold">Penanggung Jawab</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($activities as $activity)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-600 whitespace-nowrap">{{ $activity->code }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">
                                <a href="{{ route('activities.show', $activity) }}" class="hover:text-indigo-600 hover:underline">
                                    {{ $activity->name }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ $activity->category?->name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">
                                <div class="font-medium">{{ $activity->activity_date->format('d M Y') }}</div>
                                <div class="text-xs text-slate-500">{{ $activity->formatted_start_time }} - {{ $activity->formatted_end_time }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $activity->location }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $activity->person_in_charge }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <x-status-badge :status="$activity->status" />
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('activities.show', $activity) }}" class="rounded-md bg-indigo-50 px-2.5 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-100">
                                        Detail
                                    </a>
                                    <a href="{{ route('activities.edit', $activity) }}" class="rounded-md bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-700 hover:bg-amber-100">
                                        Edit
                                    </a>
                                    <button type="button"
                                            onclick="openDeleteModal('{{ route('activities.destroy', $activity) }}', '{{ addslashes($activity->name) }}')"
                                            class="rounded-md bg-rose-50 px-2.5 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-100 cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-slate-500">Tidak ada data kegiatan yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($activities->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $activities->links() }}
            </div>
        @endif
    </div>
@endsection
