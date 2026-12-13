@extends('layouts.app')

@section('title', 'Detail Kegiatan')
@section('page-title', 'Detail Kegiatan')
@section('page-subtitle', 'Informasi lengkap jadwal kegiatan')

@section('content')
    <div class="max-w-3xl space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded-md bg-slate-100 text-slate-700">
                            {{ $activity->code }}
                        </span>
                        <x-status-badge :status="$activity->status" />
                    </div>
                    <h2 class="mt-2 text-xl font-bold text-slate-900">{{ $activity->name }}</h2>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('activities.edit', $activity) }}"
                       class="rounded-lg bg-amber-50 border border-amber-200 px-3.5 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-100 transition">
                        Edit Kegiatan
                    </a>
                    <button type="button"
                            onclick="openDeleteModal('{{ route('activities.destroy', $activity) }}', '{{ addslashes($activity->name) }}')"
                            class="rounded-lg bg-rose-50 border border-rose-200 px-3.5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition cursor-pointer">
                        Hapus
                    </button>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kategori Kegiatan</div>
                    <div class="mt-1 font-medium text-slate-900">{{ $activity->category?->name ?? '-' }}</div>
                </div>

                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Penanggung Jawab</div>
                    <div class="mt-1 font-medium text-slate-900">{{ $activity->person_in_charge }}</div>
                </div>

                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal</div>
                    <div class="mt-1 font-medium text-slate-900">{{ $activity->activity_date->translatedFormat('l, d F Y') }}</div>
                </div>

                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Waktu</div>
                    <div class="mt-1 font-medium text-slate-900">{{ $activity->formatted_start_time }} - {{ $activity->formatted_end_time }} WIB</div>
                </div>

                <div class="sm:col-span-2">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Lokasi</div>
                    <div class="mt-1 font-medium text-slate-900">{{ $activity->location }}</div>
                </div>

                <div class="sm:col-span-2">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Deskripsi</div>
                    <div class="mt-1.5 text-slate-700 leading-relaxed whitespace-pre-line">
                        {{ $activity->description ?: 'Tidak ada deskripsi tambahan.' }}
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                <span>Dibuat: {{ $activity->created_at->format('d M Y, H:i') }}</span>
                <a href="{{ route('activities.index') }}" class="font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                    &larr; Kembali ke Data Kegiatan
                </a>
            </div>
        </div>
    </div>
@endsection
