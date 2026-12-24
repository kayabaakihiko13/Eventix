@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="min-h-screen bg-slate-100 lg:grid lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
    <aside class="relative isolate hidden overflow-hidden bg-slate-950 p-10 text-white lg:flex lg:flex-col lg:justify-between">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -top-24 left-1/3 h-96 w-96 rounded-full bg-indigo-600/40 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-16 h-96 w-96 rounded-full bg-fuchsia-600/25 blur-3xl"></div>
            <div class="absolute right-0 top-1/2 h-72 w-72 rounded-full bg-cyan-500/15 blur-3xl"></div>
        </div>

        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-linear-to-br from-indigo-500 to-fuchsia-500 text-white shadow-lg shadow-indigo-500/30">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                </svg>
            </span>
            <span class="text-xl font-bold tracking-tight text-white">Eventix</span>
        </a>

        <div class="max-w-md">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3.5 py-1.5 text-xs font-semibold text-indigo-200 backdrop-blur">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Gratis dan cepat
            </span>

            <h2 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">
                Buat akun, amankan tiket event favoritmu.
            </h2>
            <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                Satu akun untuk semua tiket, transaksi, dan e-tiket eventix. Daftar sekarang dan mulai pesan tiket tanpa ribet.
            </p>

            <ul class="mt-8 space-y-4 text-sm text-slate-200">
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </span>
                    E-tiket dengan kode dan barcode siap ditunjukkan di venue
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </span>
                    Riwayat transaksi dan tiket tersimpan rapi di dashboard
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </span>
                    Pembayaran aman dengan status transaksi yang transparan
                </li>
            </ul>
        </div>

        <p class="text-xs text-slate-400">&copy; {{ date('Y') }} Eventix. Semua hak dilindungi.</p>
    </aside>

    <main class="flex min-h-screen items-center justify-center px-6 py-10 sm:px-10">
        <div class="w-full max-w-lg">
            <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2.5 lg:hidden">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-indigo-500 to-fuchsia-500 text-white shadow-lg shadow-indigo-500/30">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight text-slate-900">Eventix</span>
            </a>

            <div class="rounded-3xl bg-slate-50 p-6 shadow-xl shadow-slate-900/5 ring-1 ring-slate-200/80 sm:p-8">
                <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Buat Akun Baru</p>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Daftar di Eventix</h1>
                <p class="mt-2 text-sm text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Masuk di sini</a>
                </p>

                <form
                    method="POST"
                    action="{{ route('register.store') }}"
                    class="mt-7 space-y-5"
                    x-data="{
                        username: @js(old('username', '')),
                        showPassword: false,
                        showPasswordConfirmation: false,
                        submitting: false,
                    }"
                    @submit="submitting = true"
                >
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="firstname" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Depan</label>
                            <input
                                id="firstname"
                                type="text"
                                name="firstname"
                                value="{{ old('firstname') }}"
                                required
                                autofocus
                                autocomplete="given-name"
                                placeholder="Budi"
                                class="w-full rounded-xl border border-slate-300 bg-slate-100/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                            >
                            @error('firstname')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="lastname" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Belakang</label>
                            <input
                                id="lastname"
                                type="text"
                                name="lastname"
                                value="{{ old('lastname') }}"
                                required
                                autocomplete="family-name"
                                placeholder="Santoso"
                                class="w-full rounded-xl border border-slate-300 bg-slate-100/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                            >
                            @error('lastname')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-slate-300 bg-slate-100/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="username" class="mb-1.5 block text-sm font-medium text-slate-700">Username</label>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            x-model="username"
                            value="{{ old('username') }}"
                            required
                            autocomplete="username"
                            placeholder="budi_santoso"
                            class="w-full rounded-xl border border-slate-300 bg-slate-100/70 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                        >
                        <p class="mt-1.5 text-xs text-slate-400">Gunakan huruf, angka, underscore (_), atau tanda hubung (-).</p>
                        @error('username')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        @if ($suggestions = session('username_suggestions', []))
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <span class="text-xs text-slate-500">Saran:</span>
                                @foreach ($suggestions as $suggestion)
                                    <button
                                        type="button"
                                        @click="username = @js($suggestion)"
                                        class="rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
                                    >
                                        {{ $suggestion }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
                                class="w-full rounded-xl border border-slate-300 bg-slate-100/70 px-3.5 py-2.5 pr-20 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 px-3.5 text-xs font-medium text-slate-500 hover:text-slate-900"
                                x-text="showPassword ? 'Sembunyikan' : 'Lihat'"
                            ></button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi Password</label>
                        <div class="relative">
                            <input
                                id="password_confirmation"
                                type="password"
                                :type="showPasswordConfirmation ? 'text' : 'password'"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Ulangi password"
                                class="w-full rounded-xl border border-slate-300 bg-slate-100/70 px-3.5 py-2.5 pr-20 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                            >
                            <button
                                type="button"
                                @click="showPasswordConfirmation = !showPasswordConfirmation"
                                class="absolute inset-y-0 right-0 px-3.5 text-xs font-medium text-slate-500 hover:text-slate-900"
                                x-text="showPasswordConfirmation ? 'Sembunyikan' : 'Lihat'"
                            ></button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        :disabled="submitting"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-linear-to-r from-indigo-500 to-fuchsia-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-60"
                        x-text="submitting ? 'Membuat akun...' : 'Daftar Sekarang'"
                    >Daftar Sekarang</button>
                </form>

                <p class="mt-6 border-t border-slate-100 pt-5 text-center text-xs text-slate-500">
                    Setelah mendaftar, kamu perlu verifikasi email sebelum masuk dashboard.
                </p>
            </div>

            <p class="mt-6 text-center text-sm text-slate-500">
                <a href="{{ route('home') }}" class="font-medium text-indigo-600 hover:text-indigo-700">Kembali ke Beranda</a>
            </p>
        </div>
    </main>
</div>
@endsection
