@extends('layouts.app')

@section('title', 'Beli Tiket - Eventix')

@section('content')
<div class="min-h-screen bg-slate-50 text-slate-900">
    <x-user-header active="tickets" />

    <main class="mx-auto max-w-6xl px-6 py-10">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Katalog Tiket</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Pilih Tiket Eventmu</h1>
                <p class="mt-1 text-sm text-slate-500">Tersedia tipe Student, Regular, dan VIP dengan kuota terbatas.</p>
            </div>
            <a href="{{ route('transactions.index') }}"
               class="inline-flex w-fit items-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Riwayat Pembelian
            </a>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($tickets as $ticket)
                @php
                    $jenis = $ticket->jenis->value;
                    $label = match ($jenis) {
                        'student' => 'Student',
                        'regular' => 'Regular',
                        'vip' => 'VIP',
                        default => ucfirst($jenis),
                    };
                    $accent = match ($jenis) {
                        'student' => 'from-sky-500 to-cyan-500',
                        'regular' => 'from-indigo-500 to-violet-500',
                        'vip' => 'from-amber-500 to-orange-500',
                        default => 'from-slate-500 to-slate-700',
                    };
                    $available = $ticket->status && $ticket->stock > 0;
                @endphp
                <article class="flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/10">
                    <div class="relative h-24 bg-linear-to-br {{ $accent }} p-4">
                        <div class="absolute -right-6 -top-8 h-24 w-24 rounded-full bg-white/10"></div>
                        <div class="absolute -bottom-10 left-10 h-20 w-20 rounded-full bg-black/10"></div>
                        <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                            {{ $label }}
                        </span>
                        <span class="absolute right-4 top-4 rounded-full bg-black/25 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                            Stok {{ $ticket->stock }}
                        </span>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="text-base font-bold leading-snug text-slate-900">
                            {{ $ticket->deskripsi ?: 'Tiket '.$label }}
                        </h2>

                        <div class="mt-4 flex items-end justify-between border-t border-dashed border-slate-200 pt-4">
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-400">Harga</p>
                                <p class="mt-0.5 text-xl font-extrabold text-slate-900">
                                    Rp {{ number_format($ticket->harga, 0, ',', '.') }}
                                </p>
                            </div>
                            @if ($available)
                                <a href="{{ route('tickets.show', $ticket) }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-600">
                                    Pesan Tiket
                                </a>
                            @else
                                <span class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-400">
                                    Tidak Tersedia
                                </span>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                    Belum ada tiket yang tersedia.
                </div>
            @endforelse
        </div>
    </main>
</div>
@endsection
