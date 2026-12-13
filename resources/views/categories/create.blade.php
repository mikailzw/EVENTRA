@extends('layouts.app')

@section('title', 'Tambah Kategori Kegiatan')
@section('page-title', 'Tambah Kategori Kegiatan')
@section('page-subtitle', 'Tambahkan kategori baru untuk pengelompokan kegiatan')

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Formulir Kategori Baru</h2>
        </div>

        <form method="POST" action="{{ route('categories.store') }}" class="p-6 space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Kategori <span class="text-rose-600">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Contoh: Rapat, Pelatihan, Seminar"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
                @error('name')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                          placeholder="Keterangan singkat kategori kegiatan..."
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('categories.index') }}"
                   class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition cursor-pointer">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
@endsection
