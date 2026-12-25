@extends('layouts.admin')

@section('title', 'Kelola Crew - Eventix')

@section('content')
<header class="bg-white shadow">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Panel Admin</p>
            <h1 class="text-lg font-semibold text-gray-900">Eventix</h1>
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ url('admin/dashboard') }}" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">
                &larr; Kembali
            </a>
            @if (!empty($admin))
                <span class="hidden text-sm text-gray-600 sm:inline">{{ $admin->firstname }} (Admin)</span>
            @elseif (auth()->check())
                <span class="hidden text-sm text-gray-600 sm:inline">{{ auth()->user()->firstname ?? auth()->user()->name }} (Admin)</span>
            @endif
        </div>
    </div>
</header>

<main class="mx-auto mt-6 max-w-6xl p-6">
    <div>
        <h2 class="text-2xl font-semibold text-gray-900">Tambah Akun Crew</h2>
        <p class="mt-1.5 text-sm text-gray-600">Lengkapi data akun dan file identitas crew Eventix. Crew dapat login di <span class="font-medium text-gray-900">/crew/login</span> untuk memverifikasi pembayaran.</p>
    </div>

    @if (session('success'))
        <div class="mt-6 rounded-lg border border-green-200 bg-green-50 p-3.5 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-700">
            <p class="font-medium">Periksa kembali input berikut:</p>
            <ul class="mt-1 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Tambah Akun Crew -->
    <section class="mt-8 rounded-lg bg-white p-6 shadow">
        <h3 class="mb-5 text-base font-semibold text-gray-900">Form Akun Crew</h3>

        <form action="{{ route('admin.crews.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @csrf

            <div>
                <label for="firstname" class="mb-1.5 block text-sm font-medium text-gray-700">Nama Depan</label>
                <input id="firstname" type="text" name="firstname" value="{{ old('firstname') }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">
                @error('firstname')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="lastname" class="mb-1.5 block text-sm font-medium text-gray-700">Nama Belakang</label>
                <input id="lastname" type="text" name="lastname" value="{{ old('lastname') }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">
                @error('lastname')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="username" class="mb-1.5 block text-sm font-medium text-gray-700">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">
                @error('username')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="number_phone" class="mb-1.5 block text-sm font-medium text-gray-700">No. HP</label>
                <input id="number_phone" type="text" name="number_phone" value="{{ old('number_phone') }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">
                @error('number_phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">Password Crew</label>
                <input id="password" type="password" name="password" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none">
            </div>

            <div>
                <label for="identity_file" class="mb-1.5 block text-sm font-medium text-gray-700">File Identitas (JPG/PNG/PDF, max 2MB)</label>
                <input id="identity_file" type="file" name="identity_file" accept=".jpg,.jpeg,.png,.pdf" required
                       class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm file:mr-3 file:rounded file:border-0 file:bg-gray-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200">
                @error('identity_file')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end pt-2 md:col-span-2">
                <button type="submit"
                        class="rounded-lg bg-gray-900 px-5 py-2 text-sm font-medium text-white transition hover:bg-gray-800">
                    Simpan Crew
                </button>
            </div>
        </form>
    </section>
</main>
@endsection