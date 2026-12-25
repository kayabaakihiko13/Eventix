@php
    $editing = isset($ticket);
@endphp

@if ($errors->any())
    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-700 md:col-span-2">
        <p class="font-medium">Periksa kembali input berikut:</p>
        <ul class="mt-1 list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div>
    <label for="crew_id" class="mb-1.5 block text-sm font-medium text-gray-700">Crew Penanggung Jawab (opsional)</label>
    <select id="crew_id" name="crew_id"
            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">
        <option value="">— Tanpa Crew —</option>
        @foreach ($crews as $crew)
            <option value="{{ $crew->crew_id }}" @selected(old('crew_id', $ticket->crew_id ?? '') == $crew->crew_id)>
                {{ trim($crew->firstname.' '.$crew->lastname) }} ({{ $crew->username }})
            </option>
        @endforeach
    </select>
    @error('crew_id')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="jenis" class="mb-1.5 block text-sm font-medium text-gray-700">Jenis Tiket</label>
    <select id="jenis" name="jenis" required
            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">
        <option value="">Pilih jenis tiket</option>
        @foreach ($types as $type)
            <option value="{{ $type->value }}" @selected(old('jenis', $ticket->jenis->value ?? '') === $type->value)>
                {{ ucfirst($type->value) }}
            </option>
        @endforeach
    </select>
    @error('jenis')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="harga" class="mb-1.5 block text-sm font-medium text-gray-700">Harga (Rp)</label>
    <input id="harga" type="number" min="0" name="harga" value="{{ old('harga', $ticket->harga ?? '') }}" required
           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">
    @error('harga')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="stock" class="mb-1.5 block text-sm font-medium text-gray-700">Stok / Kuota</label>
    <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', $ticket->stock ?? 0) }}" required
           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">
    @error('stock')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700">Status</label>
    <input type="hidden" name="status" value="0">
    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
        <input id="status" type="checkbox" name="status" value="1"
               @checked((bool) old('status', $ticket->status ?? true))
               class="h-4 w-4 rounded border-gray-300 text-gray-900 focus:ring-gray-900">
        Aktif dan dapat dipesan
    </label>
    @error('status')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="md:col-span-2">
    <label for="deskripsi" class="mb-1.5 block text-sm font-medium text-gray-700">Deskripsi / Nama Event</label>
    <textarea id="deskripsi" name="deskripsi" rows="3"
              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">{{ old('deskripsi', $ticket->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>
