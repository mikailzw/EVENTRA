@extends('layouts.app')

@section('title', 'Kategori Kegiatan')
@section('page-title', 'Kategori Kegiatan')
@section('page-subtitle', 'Kelola pengelompokan kategori kegiatan pada EVENTRA')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <form method="GET" action="{{ route('categories.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau deskripsi kategori..."
                       class="w-full sm:w-72 rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
                <button type="submit" class="rounded-lg bg-slate-100 border border-slate-300 px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200 transition cursor-pointer">
                    Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('categories.index') }}" class="text-xs text-slate-500 hover:text-slate-800 px-2">Reset</a>
                @endif
            </form>

            <a href="{{ route('categories.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Kategori</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold w-12">No</th>
                        <th class="px-5 py-3 font-semibold">Nama Kategori</th>
                        <th class="px-5 py-3 font-semibold">Deskripsi</th>
                        <th class="px-5 py-3 font-semibold text-center">Jumlah Kegiatan</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 text-slate-500">{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $category->name }}</td>
                            <td class="px-5 py-3.5 text-slate-600 max-w-md">{{ $category->description ?: '-' }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">
                                    {{ $category->activities_count }} kegiatan
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('categories.edit', $category) }}" class="rounded-md bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-700 hover:bg-amber-100">
                                        Edit
                                    </a>
                                    <button type="button"
                                            onclick="openDeleteModal('{{ route('categories.destroy', $category) }}', '{{ addslashes($category->name) }}')"
                                            class="rounded-md bg-rose-50 px-2.5 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-100 cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
