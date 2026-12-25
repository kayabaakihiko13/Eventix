@extends('layouts.app')

@section('title', 'Checkout Tiket - Eventix')

@section('content')
@php
    $jenis = $ticket->jenis->value;
    $label = match ($jenis) {
        'student' => 'Student',
        'regular' => 'Regular',
        'vip' => 'VIP',
        default => ucfirst($jenis),
    };
    $isStudent = $ticket->jenis === \App\Enums\TicketType::Student;
@endphp

<div class="min-h-screen bg-slate-50 text-slate-900">
    <x-user-header active="tickets" />

    <main class="mx-auto max-w-4xl px-6 py-10">
        <a href="{{ route('tickets.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
            &larr; Kembali ke Katalog
        </a>
        <div class="mt-3">
            <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Checkout</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Detail Pemesanan</h1>
        </div>

        @if ($errors->any())
            <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold">Periksa kembali input berikut:</p>
                <ul class="mt-1 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_320px]"
             x-data="{ jumlah: {{ (int) old('jumlah_tiket', 1) }}, harga: {{ (int) $ticket->harga }} }">
            <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                            Tiket {{ $label }}
                        </span>
                        <h2 class="mt-3 text-lg font-bold text-slate-900">
                            {{ $ticket->deskripsi ?: 'Tiket '.$label }}
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">Sisa stok: {{ $ticket->stock }}</p>
                    </div>
                    <p class="whitespace-nowrap text-lg font-extrabold text-slate-900">
                        Rp {{ number_format($ticket->harga, 0, ',', '.') }}
                    </p>
                </div>

                <form action="{{ route('transactions.store') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    <input type="hidden" name="ticket_id" value="{{ $ticket->ticket_id }}">

                    <div>
                        <label for="jumlah_tiket" class="mb-1.5 block text-sm font-medium text-slate-700">Jumlah Tiket</label>
                        <input id="jumlah_tiket" type="number" name="jumlah_tiket" min="1" max="{{ max($ticket->stock, 1) }}"
                               x-model.number="jumlah" value="{{ old('jumlah_tiket', 1) }}" required
                               class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>

                    @if ($isStudent)
                        <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                            <p class="text-sm font-semibold text-sky-800">Data Mahasiswa</p>
                            <p class="mt-1 text-xs text-sky-700">Wajib diisi untuk tiket Student dan akan diverifikasi.</p>

                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="asal_universitas" class="mb-1.5 block text-sm font-medium text-slate-700">Asal Universitas</label>
                                    <input id="asal_universitas" type="text" name="asal_universitas"
                                           value="{{ old('asal_universitas') }}" required
                                           placeholder="Contoh: Universitas Indonesia"
                                           class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                                </div>
                                <div>
                                    <label for="nomor_mahasiswa" class="mb-1.5 block text-sm font-medium text-slate-700">Nomor Mahasiswa / NIM</label>
                                    <input id="nomor_mahasiswa" type="text" name="nomor_mahasiswa"
                                           value="{{ old('nomor_mahasiswa') }}" required
                                           placeholder="Contoh: 1234567890"
                                           class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-col gap-3 border-t border-dashed border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Total Estimasi</p>
                            <p class="mt-0.5 text-2xl font-extrabold text-slate-900">
                                Rp <span x-text="((jumlah || 0) * harga).toLocaleString('id-ID')"></span>
                            </p>
                        </div>
                        <button type="submit" @disabled($ticket->stock < 1)
                                class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-600 disabled:cursor-not-allowed disabled:bg-slate-300">
                            Buat Transaksi
                        </button>
                    </div>
                </form>
            </section>

            <aside class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                <h3 class="text-sm font-bold uppercase tracking-widest text-slate-400">Ringkasan Tiket</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500">Jenis Tiket</dt>
                        <dd class="font-semibold text-slate-900">{{ $label }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500">Harga Satuan</dt>
                        <dd class="font-semibold text-slate-900">Rp {{ number_format($ticket->harga, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500">Jumlah</dt>
                        <dd class="font-semibold text-slate-900" x-text="jumlah || 0"></dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-dashed border-slate-200 pt-3">
                        <dt class="font-semibold text-slate-700">Total</dt>
                        <dd class="font-extrabold text-indigo-600">
                            Rp <span x-text="((jumlah || 0) * harga).toLocaleString('id-ID')"></span>
                        </dd>
                    </div>
                </dl>
                <p class="mt-5 rounded-xl bg-slate-50 p-3 text-xs leading-relaxed text-slate-500">
                    Setelah transaksi dibuat, Anda akan diarahkan ke halaman pembayaran untuk mengunggah bukti transfer.
                </p>
            </aside>
        </div>
    </main>
</div>
@endsection
