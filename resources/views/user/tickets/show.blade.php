@extends('layouts.app')

@section('title', 'E-Tiket '.$ticket['ticket_id'])

@section('content')
<div class="min-h-screen bg-slate-50 text-slate-900">
    <header class="no-print sticky top-0 z-50 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-indigo-500 to-fuchsia-500 text-white shadow-lg shadow-indigo-500/30">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight text-white">Eventix</span>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-white/15 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-white/30 hover:text-white">
                    Kembali ke Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-xl border border-white/15 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-white/30 hover:text-white">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-10">
        <div class="no-print mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Dashboard
                </a>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">E-Tiket Lengkap</h1>
                <p class="mt-1 text-sm text-slate-500">Tunjukkan halaman ini saat check-in di venue.</p>
            </div>

            <button type="button"
                    onclick="window.print()"
                    class="inline-flex w-fit items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-600">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Z" />
                </svg>
                Cetak / Simpan PDF
            </button>
        </div>

        <article class="overflow-hidden rounded-[2rem] bg-white shadow-2xl shadow-slate-900/10 ring-1 ring-slate-200/80">
            <div class="relative isolate overflow-hidden bg-linear-to-br from-indigo-600 via-violet-600 to-fuchsia-600 px-6 py-8 text-white sm:px-10 sm:py-10">
                <div class="pointer-events-none absolute inset-0 -z-10">
                    <div class="absolute -right-10 -top-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="absolute -bottom-20 left-10 h-52 w-52 rounded-full bg-black/10 blur-2xl"></div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white backdrop-blur">{{ $ticket['category'] }}</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $ticket['status'] === 'Aktif' ? 'bg-emerald-400 text-emerald-950' : 'bg-slate-900/50 text-slate-100' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $ticket['status'] === 'Aktif' ? 'bg-emerald-900' : 'bg-slate-300' }}"></span>
                        {{ $ticket['status'] }}
                    </span>
                </div>

                <h2 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">{{ $ticket['title'] }}</h2>

                <div class="mt-6 grid gap-3 text-sm text-indigo-50 sm:grid-cols-3">
                    <p class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 7.5h16.5M5.25 21h13.5A1.5 1.5 0 0 0 20.25 19.5V6.75a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5v12.75A1.5 1.5 0 0 0 5.25 21Z" />
                        </svg>
                        {{ $ticket['date'] }}
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        {{ $ticket['time'] }}
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        {{ $ticket['venue'] }}, {{ $ticket['city'] }}
                    </p>
                </div>
            </div>

            <div class="relative grid lg:grid-cols-[1fr_340px]">
                <div class="p-6 sm:p-8">
                    <h3 class="text-sm font-bold uppercase tracking-widest text-slate-400">Detail Tiket</h3>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Nama Pemegang Tiket</p>
                            <p class="mt-1 text-base font-semibold text-slate-900">{{ $ticket['holder'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Jenis Tiket</p>
                            <p class="mt-1 text-base font-semibold text-slate-900">{{ $ticket['ticket_type'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Order ID</p>
                            <p class="mt-1 font-mono text-sm font-semibold text-slate-900">{{ $ticket['order_id'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Harga Tiket</p>
                            <p class="mt-1 text-base font-semibold text-slate-900">{{ $ticket['price'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Gate Masuk</p>
                            <p class="mt-1 text-base font-semibold text-slate-900">{{ $ticket['gate'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Area / Kursi</p>
                            <p class="mt-1 text-base font-semibold text-slate-900">{{ $ticket['seat'] }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Alamat Venue</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $ticket['venue'] }} &middot; {{ $ticket['address'] }}</p>
                        </div>
                    </div>

                    <div class="mt-7 rounded-2xl border border-indigo-100 bg-indigo-50/70 p-4 text-sm text-indigo-800">
                        <p class="font-semibold">Kode Tiket</p>
                        <p class="mt-1 font-mono text-xl font-extrabold tracking-wider">{{ $ticket['ticket_id'] }}</p>
                    </div>
                </div>

                <div class="relative flex flex-col justify-center border-t border-dashed border-slate-300 bg-slate-50/70 p-6 sm:p-8 lg:border-l lg:border-t-0">
                    <span class="absolute -top-3 left-1/2 h-6 w-6 -translate-x-1/2 rounded-full bg-slate-50 ring-1 ring-slate-200 lg:left-0 lg:top-0 lg:-translate-x-1/2 lg:-translate-y-1/2"></span>
                    <span class="absolute -bottom-3 left-1/2 h-6 w-6 -translate-x-1/2 rounded-full bg-slate-50 ring-1 ring-slate-200 lg:bottom-0 lg:left-0 lg:-translate-x-1/2 lg:translate-y-1/2"></span>

                    <p class="text-center text-xs font-bold uppercase tracking-widest text-slate-400">Barcode Tiket</p>
                    <div class="mt-4">
                        <x-barcode :code="$ticket['ticket_id']" />
                    </div>
                    <p class="mt-4 text-center text-xs leading-relaxed text-slate-500">
                        Tunjukkan barcode ini ke petugas saat check-in. Barcode masih berupa contoh mockup.
                    </p>
                </div>
            </div>
        </article>

        <section class="no-print mt-8 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-sm font-extrabold text-indigo-600">1</span>
                <h3 class="mt-4 text-sm font-bold text-slate-900">Datang Lebih Awal</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">Siapkan e-tiket dan datang minimal 30 menit sebelum acara dimulai.</p>
            </div>
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-sm font-extrabold text-indigo-600">2</span>
                <h3 class="mt-4 text-sm font-bold text-slate-900">Tunjukkan Barcode</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">Petugas akan memindai barcode tiket untuk verifikasi di gate masuk.</p>
            </div>
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-sm font-extrabold text-indigo-600">3</span>
                <h3 class="mt-4 text-sm font-bold text-slate-900">Simpan E-Tiket</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">Simpan halaman ini atau cetak sebagai PDF sebagai cadangan.</p>
            </div>
        </section>
    </main>
</div>
@endsection

@push('styles')
<style>
    @media print {
        .no-print {
            display: none !important;
        }

        body {
            background: #ffffff !important;
        }
    }
</style>
@endpush
