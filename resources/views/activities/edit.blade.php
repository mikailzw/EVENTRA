@extends('layouts.app')

@section('title', 'Edit Kegiatan')
@section('page-title', 'Edit Data Kegiatan')
@section('page-subtitle', 'Perbarui informasi dan jadwal kegiatan')

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-semibold text-slate-900">Edit: {{ $activity->name }}</h2>
            <span class="font-mono text-xs text-slate-500">{{ $activity->code }}</span>
        </div>

        <form method="POST" action="{{ route('activities.update', $activity) }}" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            @include('activities._form')

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('activities.index') }}"
                   class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
