<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="code" class="block text-sm font-medium text-slate-700 mb-1.5">Kode Kegiatan <span class="text-rose-600">*</span></label>
        <input id="code" type="text" name="code" value="{{ old('code', $activity->code ?? '') }}" required
               placeholder="Contoh: EVT-2026-001"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
        @error('code')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1.5">Kategori Kegiatan <span class="text-rose-600">*</span></label>
        <select id="category_id" name="category_id" required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $activity->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Kegiatan <span class="text-rose-600">*</span></label>
        <input id="name" type="text" name="name" value="{{ old('name', $activity->name ?? '') }}" required
               placeholder="Masukkan nama kegiatan..."
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
        @error('name')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="activity_date" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Kegiatan <span class="text-rose-600">*</span></label>
        <input id="activity_date" type="date" name="activity_date"
               value="{{ old('activity_date', isset($activity) ? $activity->activity_date->toDateString() : ($defaultDate ?? now()->toDateString())) }}" required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
        @error('activity_date')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Status Kegiatan <span class="text-rose-600">*</span></label>
        <select id="status" name="status" required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
            @foreach ($statuses as $itemStatus)
                <option value="{{ $itemStatus }}" @selected(old('status', $activity->status ?? 'Akan Datang') === $itemStatus)>
                    {{ $itemStatus }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="start_time" class="block text-sm font-medium text-slate-700 mb-1.5">Waktu Mulai <span class="text-rose-600">*</span></label>
        <input id="start_time" type="time" name="start_time"
               value="{{ old('start_time', isset($activity) ? $activity->formatted_start_time : '09:00') }}" required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
        @error('start_time')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="end_time" class="block text-sm font-medium text-slate-700 mb-1.5">Waktu Selesai <span class="text-rose-600">*</span></label>
        <input id="end_time" type="time" name="end_time"
               value="{{ old('end_time', isset($activity) ? $activity->formatted_end_time : '11:00') }}" required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
        @error('end_time')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="location" class="block text-sm font-medium text-slate-700 mb-1.5">Lokasi <span class="text-rose-600">*</span></label>
        <input id="location" type="text" name="location" value="{{ old('location', $activity->location ?? '') }}" required
               placeholder="Contoh: Ruang Rapat Utama Lantai 2"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
        @error('location')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="person_in_charge" class="block text-sm font-medium text-slate-700 mb-1.5">Penanggung Jawab <span class="text-rose-600">*</span></label>
        <input id="person_in_charge" type="text" name="person_in_charge" value="{{ old('person_in_charge', $activity->person_in_charge ?? '') }}" required
               placeholder="Nama penanggung jawab kegiatan"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">
        @error('person_in_charge')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Kegiatan</label>
        <textarea id="description" name="description" rows="4"
                  placeholder="Catatan, agenda, atau keterangan tambahan kegiatan..."
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 focus:outline-none">{{ old('description', $activity->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>
