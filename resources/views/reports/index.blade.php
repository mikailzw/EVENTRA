@extends('layouts.app')

@section('title', 'Laporan Kegiatan')
@section('page-title', 'Laporan Kegiatan')
@section('page-subtitle', 'Rekapitulasi dan cetak laporan jadwal kegiatan EVENTRA')

@section('content')
    <div class="space-y-6">
        <!-- Filter & Print Toolbar (Hidden on Print) -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs p-5 no-print">
            <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div>
                    <label for="start_date" class="block text-xs font-medium text-slate-500 mb-1">Dari Tanggal</label>
                    <input id="start_date" type="date" name="start_date" value="{{ $startDate }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
                </div>

                <div>
                    <label for="end_date" class="block text-xs font-medium text-slate-500 mb-1">Sampai Tanggal</label>
                    <input id="end_date" type="date" name="end_date" value="{{ $endDate }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-medium text-slate-500 mb-1">Kategori</label>
                    <select id="category_id" name="category_id"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-medium text-slate-500 mb-1">Status</label>
                    <select id="status" name="status"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $itemStatus)
                            <option value="{{ $itemStatus }}" @selected($status === $itemStatus)>{{ $itemStatus }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition cursor-pointer">
                        Tampilkan
                    </button>
                    <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        <span>Cetak</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Printable Report Area -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-2xs p-6 sm:p-8 print-container">
            <!-- Kop Laporan -->
            <div class="border-b-2 border-indigo-600 pb-4 mb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-widest text-indigo-600">EVENTRA &bull; Sistem Informasi Jadwal Kegiatan</div>
                    <h2 class="text-xl font-bold text-slate-900 mt-0.5">LAPORAN JADWAL KEGIATAN</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Periode:
                        {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }}
                        &ndash;
                        {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}
                        &bull; Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 text-center">
                    <div class="rounded-lg bg-slate-50 border border-slate-200 px-3 py-2">
                        <div class="text-[11px] text-slate-500">Total</div>
                        <div class="text-sm font-bold text-slate-900">{{ number_format($totalActivities) }}</div>
                    </div>
                    <div class="rounded-lg bg-indigo-50 border border-indigo-200 px-3 py-2">
                        <div class="text-[11px] text-indigo-700">Akan Datang</div>
                        <div class="text-sm font-bold text-indigo-800">{{ number_format($upcomingCount) }}</div>
                    </div>
                    <div class="rounded-lg bg-amber-50 border border-amber-200 px-3 py-2">
                        <div class="text-[11px] text-amber-700">Berlangsung</div>
                        <div class="text-sm font-bold text-amber-800">{{ number_format($ongoingCount) }}</div>
                    </div>
                    <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-2">
                        <div class="text-[11px] text-emerald-700">Selesai</div>
                        <div class="text-sm font-bold text-emerald-800">{{ number_format($completedCount) }}</div>
                    </div>
                    <div class="rounded-lg bg-rose-50 border border-rose-200 px-3 py-2">
                        <div class="text-[11px] text-rose-700">Dibatalkan</div>
                        <div class="text-sm font-bold text-rose-800">{{ number_format($cancelledCount) }}</div>
                    </div>
                </div>
            </div>

            <!-- Activities Report Table -->
            <div class="overflow-x-auto border border-slate-200 rounded-lg">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5 font-semibold w-10">No</th>
                            <th class="px-4 py-2.5 font-semibold">Kode</th>
                            <th class="px-4 py-2.5 font-semibold">Nama Kegiatan</th>
                            <th class="px-4 py-2.5 font-semibold">Kategori</th>
                            <th class="px-4 py-2.5 font-semibold">Tanggal</th>
                            <th class="px-4 py-2.5 font-semibold">Waktu</th>
                            <th class="px-4 py-2.5 font-semibold">Lokasi</th>
                            <th class="px-4 py-2.5 font-semibold">Penanggung Jawab</th>
                            <th class="px-4 py-2.5 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($activities as $row)
                            <tr>
                                <td class="px-4 py-2.5 text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2.5 font-mono text-xs text-slate-600 whitespace-nowrap">{{ $row->code }}</td>
                                <td class="px-4 py-2.5 font-medium text-slate-900">{{ $row->name }}</td>
                                <td class="px-4 py-2.5 text-slate-700">{{ $row->category?->name ?? '-' }}</td>
                                <td class="px-4 py-2.5 text-slate-700 whitespace-nowrap">{{ $row->activity_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5 text-slate-700 whitespace-nowrap">{{ $row->formatted_start_time }} - {{ $row->formatted_end_time }}</td>
                                <td class="px-4 py-2.5 text-slate-700">{{ $row->location }}</td>
                                <td class="px-4 py-2.5 text-slate-700">{{ $row->person_in_charge }}</td>
                                <td class="px-4 py-2.5 whitespace-nowrap">
                                    <x-status-badge :status="$row->status" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-12 text-center text-slate-500">
                                    Tidak ada data kegiatan yang sesuai dengan filter laporan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
