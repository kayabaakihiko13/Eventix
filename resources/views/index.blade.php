@extends('layouts.app')

@section('title', 'Eventix — Temukan Event Seru & Pesan Tiket Online')

@section('content')
@php
    $events = [
        [
            'title' => 'Neon Night Festival 2027',
            'category' => 'Musik',
            'day' => '20',
            'month' => 'FEB',
            'location' => 'Gelora Bung Karno, Jakarta',
            'price' => 'Rp 149.000',
            'cover' => 'from-indigo-600 via-violet-600 to-fuchsia-600',
        ],
        [
            'title' => 'Soundwave Music Fest',
            'category' => 'Festival',
            'day' => '06',
            'month' => 'MAR',
            'location' => 'Lapangan Gasibu, Bandung',
            'price' => 'Rp 199.000',
            'cover' => 'from-sky-600 via-cyan-600 to-teal-500',
        ],
        [
            'title' => 'Startup & Creative Summit',
            'category' => 'Seminar',
            'day' => '28',
            'month' => 'MAR',
            'location' => 'ICE BSD, Tangerang',
            'price' => 'Rp 99.000',
            'cover' => 'from-amber-500 via-orange-500 to-rose-500',
        ],
    ];

    $features = [
        [
            'title' => 'E-Tiket QR Instan',
            'desc' => 'Tiket digital langsung terbit setelah pembayaran dan siap dipindai di lokasi event.',
            'icon' => 'M3.75 4.5A1.75 1.75 0 0 1 5.5 2.75h2.25v6.5H3.75v-4.75Zm0 7.75h4v3.5H5.5a1.75 1.75 0 0 1-1.75-1.75V12.25Zm12 0h-4v3.5h5.75a1.75 1.75 0 0 0 1.75-1.75v-1.75ZM18 4.5a1.75 1.75 0 0 0-1.75-1.75h-2.25v6.5h4V4.5ZM9 4.5h6v2H9v-2Zm0 4.75h6v2H9v-2Zm0 4.75h1.5v2H9v-2Zm3 0h3v2h-3v-2Z',
            'accent' => 'from-indigo-500 to-violet-500',
        ],
        [
            'title' => 'Pembayaran Aman',
            'desc' => 'Transaksi diproses cepat dan aman dengan status pembayaran yang transparan.',
            'icon' => 'M12 3 4.5 6v5.25c0 4.7 3.2 8.06 7.5 9.75 4.3-1.69 7.5-5.05 7.5-9.75V6L12 3Zm-1.3 12.2-3.1-3.1 1.4-1.4 1.7 1.7 4.2-4.2 1.4 1.4-5.6 5.6Z',
            'accent' => 'from-emerald-500 to-teal-500',
        ],
        [
            'title' => 'Akses Tiket Dimana Saja',
            'desc' => 'Buka daftar tiket dan e-tiket milikmu kapan pun lewat HP, tablet, maupun desktop.',
            'icon' => 'M8 2.75A2.25 2.25 0 0 0 5.75 5v14A2.25 2.25 0 0 0 8 21.25h8A2.25 2.25 0 0 0 18.25 19V5A2.25 2.25 0 0 0 16 2.75H8Zm0 1.75h8a.5.5 0 0 1 .5.5v11.5h-9V5a.5.5 0 0 1 .5-.5Zm3.25 13.75h1.5v1.5h-1.5V18.25Z',
            'accent' => 'from-fuchsia-500 to-rose-500',
        ],
    ];

    $steps = [
        ['number' => '1', 'title' => 'Pilih Event', 'desc' => 'Cari event favoritmu dan pilih jenis tiket yang diinginkan.'],
        ['number' => '2', 'title' => 'Lakukan Pembayaran', 'desc' => 'Selesaikan pembayaran dengan aman lewat metode yang tersedia.'],
        ['number' => '3', 'title' => 'Tunjukkan E-Tiket', 'desc' => 'E-tiket dengan kode QR langsung siap ditunjukkan saat masuk venue.'],
    ];

    $dashboardRoute = auth()->check() && auth()->user()->isAdmin()
        ? route('admin.dashboard')
        : route('dashboard');
@endphp

<div class="min-h-screen bg-gray-50 font-sans text-gray-900" x-data="{ open: false }">

    {{-- Navbar --}}
    <header class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/85 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="{{ auth()->check() ? $dashboardRoute : route('home') }}" class="group flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-indigo-500 to-fuchsia-500 text-white shadow-lg shadow-indigo-500/30 transition group-hover:scale-105">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight text-white">Eventix</span>
            </a>

            <div class="hidden items-center gap-8 text-sm font-medium text-slate-300 md:flex">
                <a href="#event" class="transition hover:text-white">Event</a>
                <a href="#keunggulan" class="transition hover:text-white">Keunggulan</a>
                <a href="#cara-kerja" class="transition hover:text-white">Cara Kerja</a>
                <a href="#bantuan" class="transition hover:text-white">Bantuan</a>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                @auth
                    <a href="{{ $dashboardRoute }}" class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-indigo-50">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl border border-white/15 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-white/30 hover:text-white">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="rounded-xl border border-white/15 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-white/30 hover:text-white">
                        Masuk
                    </a>
                    <a href="{{ route('tickets.index') }}" class="rounded-xl bg-linear-to-r from-indigo-500 to-fuchsia-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:brightness-110">
                        Pesan Tiket
                    </a>
                @endauth
            </div>

            <button type="button" @click="open = ! open" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 text-slate-200 md:hidden" aria-label="Buka menu">
                <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg x-show="open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </nav>

        <div x-show="open" x-transition.origin.top class="border-t border-white/10 bg-slate-950 px-6 py-4 md:hidden">
            <div class="flex flex-col gap-1 text-sm font-medium text-slate-300">
                <a href="#event" @click="open = false" class="rounded-lg px-2 py-2 transition hover:bg-white/5 hover:text-white">Event</a>
                <a href="#keunggulan" @click="open = false" class="rounded-lg px-2 py-2 transition hover:bg-white/5 hover:text-white">Keunggulan</a>
                <a href="#cara-kerja" @click="open = false" class="rounded-lg px-2 py-2 transition hover:bg-white/5 hover:text-white">Cara Kerja</a>
                <a href="#bantuan" @click="open = false" class="rounded-lg px-2 py-2 transition hover:bg-white/5 hover:text-white">Bantuan</a>
            </div>

            <div class="mt-4 flex flex-col gap-3">
                @auth
                    <a href="{{ $dashboardRoute }}" class="rounded-xl bg-white px-4 py-2.5 text-center text-sm font-semibold text-slate-900">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-white/15 px-4 py-2.5 text-sm font-medium text-slate-200">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="rounded-xl border border-white/15 px-4 py-2.5 text-center text-sm font-medium text-slate-200">
                        Masuk
                    </a>
                    <a href="{{ route('tickets.index') }}" @click="open = false" class="rounded-xl bg-linear-to-r from-indigo-500 to-fuchsia-500 px-4 py-2.5 text-center text-sm font-semibold text-white">
                        Pesan Tiket
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="relative isolate overflow-hidden bg-slate-950 text-white">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -top-40 left-1/2 h-[520px] w-[520px] -translate-x-1/2 rounded-full bg-indigo-600/30 blur-3xl"></div>
            <div class="absolute -bottom-40 -right-20 h-96 w-96 rounded-full bg-fuchsia-600/20 blur-3xl"></div>
            <div class="absolute -left-32 top-1/3 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>
        </div>

        <div class="mx-auto grid max-w-6xl items-center gap-14 px-6 pb-20 pt-16 sm:pt-20 lg:grid-cols-2 lg:gap-16 lg:pb-28 lg:pt-24">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3.5 py-1.5 text-xs font-semibold text-indigo-200 backdrop-blur">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Platform Tiket Event Terpercaya
                </span>

                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-6xl">
                    Temukan Event Seru,
                    <span class="block bg-linear-to-r from-indigo-300 via-violet-300 to-fuchsia-300 bg-clip-text text-transparent">
                        Pesan Tiket Tanpa Ribet.
                    </span>
                </h1>

                <p class="mt-5 max-w-lg text-base leading-relaxed text-slate-300 sm:text-lg">
                    Dari konser musik sampai seminar kreatif, semua tiket event favoritmu ada di satu tempat. Pesan cepat, bayar aman, dan terima e-tiket instan.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="#event" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-linear-to-r from-indigo-500 to-fuchsia-500 px-6 py-3.5 text-sm font-semibold text-white shadow-xl shadow-indigo-500/30 transition hover:-translate-y-0.5 hover:brightness-110">
                        Jelajahi Event
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a href="#cara-kerja" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-white/15 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur transition hover:border-white/30 hover:bg-white/10">
                        Cara Kerja
                    </a>
                </div>

                <div class="mt-8 flex items-center gap-4">
                    <div class="flex -space-x-2">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-slate-950 bg-indigo-500 text-xs font-bold text-white">A</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-slate-950 bg-fuchsia-500 text-xs font-bold text-white">R</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-slate-950 bg-cyan-500 text-xs font-bold text-white">S</span>
                    </div>
                    <p class="text-sm text-slate-400">
                        Dipercaya <span class="font-semibold text-white">10.000+</span> penggemar event
                    </p>
                </div>
            </div>

            {{-- Mockup e-ticket --}}
            <div class="relative mx-auto w-full max-w-md">
                <div class="relative rotate-1 rounded-3xl bg-white p-5 text-slate-900 shadow-2xl shadow-indigo-950/50 transition duration-500 hover:rotate-0">
                    <div class="rounded-2xl bg-linear-to-br from-indigo-600 via-violet-600 to-fuchsia-600 p-5">
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white backdrop-blur">Musik</span>
                            <span class="text-xs font-medium text-white/80">E-Tiket</span>
                        </div>
                        <h3 class="mt-10 text-xl font-bold text-white">Neon Night Festival</h3>
                        <p class="mt-1 text-sm text-white/80">20 Feb 2027 &middot; Jakarta</p>
                    </div>

                    <div class="relative mt-5 flex items-center justify-between border-t border-dashed border-gray-200 pt-5">
                        <span class="absolute -left-8 -top-3 h-6 w-6 rounded-full bg-slate-950"></span>
                        <span class="absolute -right-8 -top-3 h-6 w-6 rounded-full bg-slate-950"></span>

                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400">Kode Tiket</p>
                            <p class="mt-1 font-mono text-sm font-bold text-slate-900">EVX-2027-0042</p>
                        </div>

                        <svg viewBox="0 0 96 96" class="h-24 w-24 text-slate-900" fill="currentColor" aria-hidden="true">
                            <rect x="4" y="4" width="28" height="28" rx="4" fill="none" stroke="currentColor" stroke-width="6" />
                            <rect x="12" y="12" width="12" height="12" rx="2" />
                            <rect x="64" y="4" width="28" height="28" rx="4" fill="none" stroke="currentColor" stroke-width="6" />
                            <rect x="72" y="12" width="12" height="12" rx="2" />
                            <rect x="4" y="64" width="28" height="28" rx="4" fill="none" stroke="currentColor" stroke-width="6" />
                            <rect x="12" y="72" width="12" height="12" rx="2" />
                            <rect x="40" y="8" width="6" height="6" rx="1" />
                            <rect x="48" y="16" width="6" height="6" rx="1" />
                            <rect x="40" y="26" width="6" height="6" rx="1" />
                            <rect x="52" y="40" width="6" height="6" rx="1" />
                            <rect x="42" y="48" width="6" height="6" rx="1" />
                            <rect x="72" y="42" width="6" height="6" rx="1" />
                            <rect x="84" y="50" width="6" height="6" rx="1" />
                            <rect x="62" y="40" width="6" height="6" rx="1" />
                            <rect x="40" y="64" width="6" height="6" rx="1" />
                            <rect x="50" y="72" width="6" height="6" rx="1" />
                            <rect x="42" y="82" width="6" height="6" rx="1" />
                            <rect x="64" y="64" width="6" height="6" rx="1" />
                            <rect x="76" y="72" width="6" height="6" rx="1" />
                            <rect x="84" y="64" width="6" height="6" rx="1" />
                            <rect x="66" y="84" width="6" height="6" rx="1" />
                            <rect x="82" y="84" width="8" height="6" rx="1" />
                        </svg>
                    </div>

                    <div class="mt-5 flex items-center justify-between rounded-2xl bg-emerald-50 px-4 py-3">
                        <div class="flex items-center gap-2 text-sm font-semibold text-emerald-700">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-500 text-white">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                            Tiket Aktif
                        </div>
                        <span class="text-xs font-medium text-emerald-600">1 Orang</span>
                    </div>
                </div>

                <div class="absolute -right-4 top-16 hidden items-center gap-2 rounded-2xl bg-white/95 px-3.5 py-2.5 text-sm font-semibold text-slate-900 shadow-xl shadow-indigo-950/30 backdrop-blur sm:flex">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-500 text-white">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </span>
                    E-Tiket Instan
                </div>

                <div class="absolute -left-4 bottom-14 hidden items-center gap-2 rounded-2xl bg-white/95 px-3.5 py-2.5 text-sm font-semibold text-slate-900 shadow-xl shadow-indigo-950/30 backdrop-blur sm:flex">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-indigo-500 text-white">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v5.25c0 4.7 3.2 8.06 7.5 9.75 4.3-1.69 7.5-5.05 7.5-9.75V6L12 3Z" />
                        </svg>
                    </span>
                    Pembayaran Aman
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 bg-white/[0.03]">
            <div class="mx-auto grid max-w-6xl grid-cols-3 divide-x divide-white/10 px-6 text-center">
                <div class="px-2 py-6">
                    <p class="text-2xl font-extrabold sm:text-3xl">120+</p>
                    <p class="mt-1 text-xs text-slate-400 sm:text-sm">Event Aktif</p>
                </div>
                <div class="px-2 py-6">
                    <p class="text-2xl font-extrabold sm:text-3xl">50rb+</p>
                    <p class="mt-1 text-xs text-slate-400 sm:text-sm">Tiket Terjual</p>
                </div>
                <div class="px-2 py-6">
                    <p class="text-2xl font-extrabold sm:text-3xl">4.9/5</p>
                    <p class="mt-1 text-xs text-slate-400 sm:text-sm">Rating Pengguna</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Event Mendatang --}}
    <section id="event" class="mx-auto max-w-6xl px-6 py-20">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Event Pilihan</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">Jangan Lewatkan Event Terdekat</h2>
                <p class="mt-2 max-w-xl text-sm text-gray-500 sm:text-base">Pilih event yang paling kamu tunggu dan amankan tiketmu sebelum kehabisan.</p>
            </div>
            <a href="#" class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">
                Lihat semua event
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($events as $event)
                <article class="group overflow-hidden rounded-3xl bg-white ring-1 ring-gray-200/80 transition duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-gray-900/10">
                    <div class="relative h-44 bg-linear-to-br {{ $event['cover'] }}">
                        <div class="absolute -right-8 -top-10 h-32 w-32 rounded-full bg-white/10"></div>
                        <div class="absolute -bottom-12 left-10 h-28 w-28 rounded-full bg-black/10"></div>

                        <div class="absolute left-4 top-4 rounded-2xl bg-white/95 px-3 py-2 text-center text-slate-900 shadow-lg backdrop-blur">
                            <span class="block text-lg font-extrabold leading-none">{{ $event['day'] }}</span>
                            <span class="mt-0.5 block text-[10px] font-bold tracking-widest text-indigo-600">{{ $event['month'] }}</span>
                        </div>

                        <span class="absolute right-4 top-4 rounded-full bg-black/25 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                            {{ $event['category'] }}
                        </span>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 transition group-hover:text-indigo-600">{{ $event['title'] }}</h3>
                        <p class="mt-2 flex items-center gap-1.5 text-sm text-gray-500">
                            <svg class="h-4 w-4 shrink-0 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            {{ $event['location'] }}
                        </p>

                        <div class="mt-5 flex items-center justify-between border-t border-dashed border-gray-200 pt-5">
                            <div>
                                <p class="text-xs text-gray-400">Mulai dari</p>
                                <p class="text-lg font-extrabold text-gray-900">{{ $event['price'] }}</p>
                            </div>
                            <a href="{{ route('tickets.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-600">
                                Pesan
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Keunggulan --}}
    <section id="keunggulan" class="bg-white py-20">
        <div class="mx-auto max-w-6xl px-6">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Kenapa Eventix?</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">Semua Kebutuhan Tiket Eventmu, Satu Platform</h2>
                <p class="mt-3 text-sm text-gray-500 sm:text-base">Pengalaman pesan tiket yang cepat, aman, dan modern dari awal sampai kamu masuk venue.</p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ($features as $feature)
                    <div class="group rounded-3xl border border-gray-100 bg-gray-50/60 p-7 transition duration-300 hover:border-indigo-100 hover:bg-white hover:shadow-lg hover:shadow-indigo-500/5">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-linear-to-br {{ $feature['accent'] }} text-white shadow-lg shadow-indigo-500/20 transition group-hover:scale-105">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="{{ $feature['icon'] }}" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-gray-900">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara Kerja --}}
    <section id="cara-kerja" class="mx-auto max-w-6xl px-6 py-20">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Cara Kerja</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">Pesan Tiket Hanya Dalam 3 Langkah</h2>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ($steps as $step)
                <div class="relative rounded-3xl bg-white p-7 ring-1 ring-gray-200/70 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-linear-to-br from-indigo-500 to-fuchsia-500 text-base font-extrabold text-white shadow-lg shadow-indigo-500/30">
                        {{ $step['number'] }}
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-gray-900">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-6xl px-6 pb-20">
        <div class="relative isolate overflow-hidden rounded-[2rem] bg-linear-to-br from-indigo-600 via-violet-600 to-fuchsia-600 px-6 py-14 text-center text-white shadow-2xl shadow-indigo-500/25 sm:px-12">
            <div class="pointer-events-none absolute inset-0 -z-10">
                <div class="absolute -left-16 -top-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -bottom-20 -right-10 h-64 w-64 rounded-full bg-black/10 blur-2xl"></div>
            </div>

            <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Siap ke Event Berikutnya?</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm text-indigo-100 sm:text-base">Temukan event impianmu sekarang dan dapatkan e-tiket instan tanpa antre panjang.</p>

            <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('tickets.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-white px-6 py-3.5 text-sm font-semibold text-indigo-700 shadow-lg transition hover:-translate-y-0.5 hover:bg-indigo-50">
                    Mulai Pesan Tiket
                </a>
                @auth
                    <a href="{{ $dashboardRoute }}" class="inline-flex items-center justify-center rounded-2xl border border-white/25 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                        Buka Dashboard
                    </a>
                @endauth
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer id="bantuan" class="border-t border-gray-200 bg-white">
        <div class="mx-auto grid max-w-6xl gap-10 px-6 py-14 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2">
                <a href="{{ auth()->check() ? $dashboardRoute : route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-indigo-500 to-fuchsia-500 text-white shadow-lg shadow-indigo-500/30">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                        </svg>
                    </span>
                    <span class="text-lg font-bold tracking-tight text-gray-900">Eventix</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-gray-500">
                    Platform tiket event yang membuat pengalaman menonton konser, festival, dan acara favoritmu jadi lebih mudah.
                </p>
            </div>

            <div>
                <h4 class="text-sm font-bold text-gray-900">Jelajahi</h4>
                <ul class="mt-4 space-y-2.5 text-sm text-gray-500">
                    <li><a href="#event" class="transition hover:text-indigo-600">Event</a></li>
                    <li><a href="#keunggulan" class="transition hover:text-indigo-600">Keunggulan</a></li>
                    <li><a href="#cara-kerja" class="transition hover:text-indigo-600">Cara Kerja</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-bold text-gray-900">Bantuan</h4>
                <ul class="mt-4 space-y-2.5 text-sm text-gray-500">
                    <li><a href="#" class="transition hover:text-indigo-600">FAQ</a></li>
                    <li><a href="#" class="transition hover:text-indigo-600">Hubungi Kami</a></li>
                    <li><a href="#" class="transition hover:text-indigo-600">Syarat &amp; Ketentuan</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-200">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-6 py-6 text-xs text-gray-500 sm:flex-row">
                <p>&copy; {{ date('Y') }} Eventix. Semua hak dilindungi.</p>
                <p>Dibuat dengan Laravel &amp; Tailwind CSS</p>
            </div>
        </div>
    </footer>
</div>
@endsection