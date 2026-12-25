@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
@php
    $accents = [
        'from-indigo-600 via-violet-600 to-fuchsia-600',
        'from-sky-600 via-cyan-600 to-teal-500',
        'from-amber-500 via-orange-500 to-rose-500',
    ];
@endphp

<div class="min-h-screen bg-slate-50 text-slate-900">
    <x-user-header active="dashboard" />

    <section class="relative isolate overflow-hidden bg-slate-950 text-white">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -top-32 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-indigo-600/35 blur-3xl"></div>
            <div class="absolute -bottom-40 right-0 h-96 w-96 rounded-full bg-fuchsia-600/25 blur-3xl"></div>
            <div class="absolute -left-24 top-10 h-72 w-72 rounded-full bg-cyan-500/15 blur-3xl"></div>
        </div>

        <div class="mx-auto max-w-6xl px-6 pb-28 pt-12 sm:pt-16">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3.5 py-1.5 text-xs font-semibold text-indigo-200 backdrop-blur">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Dashboard Pengguna
            </span>

            <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">
                Halo, {{ $user->firstname }}!
            </h1>
            <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-300 sm:text-base">
                Semua tiket dan transaksi eventix kamu ada di sini. Siapkan e-tiketmu sebelum berangkat ke venue.
            </p>
            <p class="mt-2 text-xs text-slate-400">{{ $user->email }} &middot; {{ $user->username }}</p>

            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                <a href="#tiket" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-linear-to-r from-indigo-500 to-fuchsia-500 px-5 py-3 text-sm font-semibold text-white shadow-xl shadow-indigo-500/30 transition hover:-translate-y-0.5 hover:brightness-110">
                    Lihat Tiket Saya
                </a>
                <a href="{{ route('tickets.index') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:border-white/30 hover:bg-white/10">
                    Beli Tiket
                </a>
                <a href="#event-berikutnya" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:border-white/30 hover:bg-white/10">
                    Jelajahi Event
                </a>
            </div>
        </div>
    </section>

    <main class="mx-auto -mt-14 max-w-6xl px-6 pb-20">
        @if (session('status'))
            <div class="mb-4 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700 shadow-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Tiket Aktif</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold">{{ $activeTicketsCount }}</p>
                <p class="mt-1 text-xs text-slate-400">Siap dipakai di venue</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Tiket</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 2.75A2.25 2.25 0 0 0 5.75 5v14A2.25 2.25 0 0 0 8 21.25h8A2.25 2.25 0 0 0 18.25 19V5A2.25 2.25 0 0 0 16 2.75H8Zm0 1.75h8a.5.5 0 0 1 .5.5v11.5h-9V5a.5.5 0 0 1 .5-.5Zm3.25 13.75h1.5v1.5h-1.5V18.25Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold">{{ $ticketsCount }}</p>
                <p class="mt-1 text-xs text-slate-400">Semua tiket milikmu</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Transaksi</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9v10.125c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125V9M4.5 5.25h15l1.5 3H3l1.5-3Zm5.25 8.25h4.5" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold">{{ $transactionsCount }}</p>
                <p class="mt-1 text-xs text-slate-400">Riwayat pembelian</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Belanja</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m4.5-13.5c0-1.243-2.015-2.25-4.5-2.25s-4.5 1.007-4.5 2.25S9.515 9.75 12 9.75s4.5 1.007 4.5 2.25-2.015 2.25-4.5 2.25-4.5-1.007-4.5-2.25" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-2xl font-extrabold">{{ $totalSpent }}</p>
                <p class="mt-1 text-xs text-slate-400">Transaksi lunas</p>
            </div>
        </div>

        <section id="event-berikutnya" class="mt-10">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Next Event</p>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight">Event Berikutnya</h2>
                    <p class="mt-1 text-sm text-slate-500">Tiket event yang masih tersedia untuk kamu pesan.</p>
                </div>
                <a href="{{ route('tickets.index') }}" class="inline-flex w-fit items-center gap-1.5 text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">
                    Lihat semua tiket
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($nextEvents as $event)
                    @php
                        $jenis = $event->jenis->value;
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
                    @endphp
                    <article class="flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/10">
                        <div class="relative h-24 bg-linear-to-br {{ $accent }} p-4">
                            <div class="absolute -right-6 -top-8 h-24 w-24 rounded-full bg-white/10"></div>
                            <div class="absolute -bottom-10 left-10 h-20 w-20 rounded-full bg-black/10"></div>
                            <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white backdrop-blur">{{ $label }}</span>
                            <span class="absolute right-4 top-4 rounded-full bg-black/25 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                                Stok {{ $event->stock }}
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-base font-bold leading-snug text-slate-900">
                                {{ $event->deskripsi ?: 'Tiket '.$label }}
                            </h3>
                            <div class="mt-4 flex items-end justify-between border-t border-dashed border-slate-200 pt-4">
                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-400">Harga</p>
                                    <p class="mt-0.5 text-lg font-extrabold text-slate-900">
                                        Rp {{ number_format($event->harga, 0, ',', '.') }}
                                    </p>
                                </div>
                                <a href="{{ route('tickets.show', $event) }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-600">
                                    Pesan
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
                        Belum ada event yang tersedia.
                    </div>
                @endforelse
            </div>
        </section>

        <section id="tiket" class="mt-10">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">E-Tiket</p>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight">Tiket Saya</h2>
                    <p class="mt-1 text-sm text-slate-500">Pilih tiket untuk melihat kode dan barcode lengkap.</p>
                </div>
                <span class="inline-flex w-fit items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                    {{ $ticketsCount }} tiket
                </span>
            </div>

            <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($tickets as $ticket)
                    @php $accent = $accents[$loop->index % count($accents)]; @endphp
                    <article class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/10">
                        <div class="relative h-32 bg-linear-to-br {{ $accent }}">
                            <div class="absolute -right-8 -top-10 h-28 w-28 rounded-full bg-white/10"></div>
                            <div class="absolute -bottom-10 left-12 h-24 w-24 rounded-full bg-black/10"></div>

                            <div class="absolute left-4 top-4 rounded-2xl bg-white/95 px-3 py-2 text-center text-slate-900 shadow-lg backdrop-blur">
                                <span class="block text-lg font-extrabold leading-none">{{ $ticket['day'] }}</span>
                                <span class="mt-0.5 block text-[10px] font-bold tracking-widest text-indigo-600">{{ $ticket['month'] }}</span>
                            </div>

                            <span class="absolute right-4 top-4 rounded-full bg-black/25 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                                {{ $ticket['category'] }}
                            </span>

                            <span class="absolute bottom-3 left-4 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $ticket['status'] === 'Aktif' ? 'bg-emerald-500 text-white' : 'bg-slate-900/60 text-slate-200' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $ticket['status'] === 'Aktif' ? 'bg-white' : 'bg-slate-400' }}"></span>
                                {{ $ticket['status'] }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-lg font-bold leading-snug text-slate-900">{{ $ticket['title'] }}</h3>

                            <div class="mt-3 space-y-2 text-sm text-slate-500">
                                <p class="flex items-center gap-2">
                                    <svg class="h-4 w-4 shrink-0 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    {{ $ticket['venue'] }}, {{ $ticket['city'] }}
                                </p>
                                <p class="flex items-center gap-2">
                                    <svg class="h-4 w-4 shrink-0 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 7.5h16.5M5.25 21h13.5A1.5 1.5 0 0 0 20.25 19.5V6.75a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5v12.75A1.5 1.5 0 0 0 5.25 21Z" />
                                    </svg>
                                    {{ $ticket['date'] }}
                                </p>
                            </div>

                            <div class="mt-4 flex items-center justify-between rounded-xl border border-dashed border-slate-200 bg-slate-50 px-3.5 py-2.5">
                                <span class="text-[10px] font-semibold uppercase tracking-widest text-slate-400">Kode Tiket</span>
                                <span class="font-mono text-xs font-bold text-slate-800">{{ $ticket['ticket_id'] }}</span>
                            </div>

                            <a href="{{ route('user.tickets.show', $ticket['ticket_id']) }}"
                               class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition group-hover:bg-indigo-600">
                                Lihat E-Tiket Lengkap
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                        Belum ada tiket.
                    </div>
                @endforelse
            </div>
        </section>

        <section id="transaksi" class="mt-12 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80">
            <div class="flex flex-col gap-2 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Transaksi Terbaru</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Riwayat pembelian tiket kamu.</p>
                </div>
                <span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                    {{ count($transactions) }} transaksi
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Order ID</th>
                            <th class="px-6 py-3">Event</th>
                            <th class="px-6 py-3">Metode</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($transactions as $transaction)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-6 py-4">
                                    <p class="font-mono text-xs font-semibold text-slate-900">{{ $transaction['order_id'] }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400">{{ $transaction['date'] }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-900">{{ $transaction['title'] }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $transaction['detail'] }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $transaction['method'] }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $transaction['status'] === 'Lunas' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $transaction['status'] === 'Lunas' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ $transaction['status'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-slate-900">{{ $transaction['total'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
@endsection
