@extends('layouts.app')

@section('title', 'Bukti Pembayaran '.$transaction->kode_booking.' - Eventix')

@section('content')
<div class="min-h-screen bg-slate-50 text-slate-900">
    @if ($isCrew)
        <header class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl">
            <div class="mx-auto flex max-w-4xl items-center justify-between px-6 py-4">
                <a href="{{ route('crew.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-indigo-500 to-fuchsia-500 text-white shadow-lg shadow-indigo-500/30">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                        </svg>
                    </span>
                    <span class="text-lg font-bold tracking-tight text-white">Eventix</span>
                </a>
                <a href="{{ $backUrl }}" class="text-sm font-medium text-slate-200 transition hover:text-white">
                    &larr; {{ $backLabel }}
                </a>
            </div>
        </header>
    @else
        <x-user-header active="transactions" />
    @endif

    <main class="mx-auto max-w-4xl px-6 py-10">
        @unless ($isCrew)
            <a href="{{ $backUrl }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
                &larr; {{ $backLabel }}
            </a>
        @endunless

        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Dokumen Rahasia</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Bukti Pembayaran</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Halaman ini hanya dapat diakses oleh pemilik transaksi dan admin Eventix.
                </p>
            </div>
            <span class="inline-flex w-fit rounded-full bg-slate-900 px-3 py-1.5 font-mono text-xs font-semibold text-white">
                {{ $transaction->kode_booking }}
            </span>
        </div>

        <section class="mt-6 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80">
            <div class="flex flex-col gap-2 border-b border-slate-200 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-900">
                        {{ $transaction->ticket?->deskripsi ?: 'Transaksi Tiket' }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500">
                        {{ $transaction->jumlah_tiket }} tiket &middot; Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}
                    </p>
                </div>
                <span class="inline-flex w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                    File Privat
                </span>
            </div>

            <div class="p-4 sm:p-6">
                @if ($isPdf)
                    <iframe src="{{ route('transactions.proof.file', $transaction) }}"
                            title="Bukti Pembayaran"
                            class="h-[70vh] w-full rounded-2xl border border-slate-200 bg-slate-100"></iframe>
                    <p class="mt-3 text-center text-xs text-slate-500">
                        Jika dokumen tidak tampil,
                        <a href="{{ route('transactions.proof.file', $transaction) }}" target="_blank"
                           class="font-semibold text-indigo-600 hover:underline">buka di tab baru</a>.
                    </p>
                @else
                    <div class="flex justify-center rounded-2xl bg-slate-100 p-3">
                        <img src="{{ route('transactions.proof.file', $transaction) }}"
                             alt="Bukti Pembayaran"
                             class="max-h-[70vh] w-auto rounded-xl object-contain shadow-sm">
                    </div>
                @endif
            </div>
        </section>

        <p class="mt-4 text-center text-xs text-slate-400">
            Nama file asli tidak ditampilkan. File disimpan secara privat di server dan tidak dapat diakses tanpa login.
        </p>
    </main>
</div>
@endsection
