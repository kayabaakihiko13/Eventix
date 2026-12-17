@extends('layouts.app')

@section('title', 'Register Admin')

@section('content')
<div class="flex min-h-screen items-center justify-center p-6">
    <div class="w-full max-w-md rounded-lg bg-white p-6 shadow">
        <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-gray-500">Panel Admin</p>
        <h1 class="mb-6 text-2xl font-semibold">Register Admin</h1>

        <form
            method="POST"
            action="{{ route('admin.register.store') }}"
            class="space-y-4"
            x-data="{ showPassword: false, submitting: false }"
            @submit="submitting = true"
        >
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="firstname" class="mb-1 block text-sm font-medium">Firstname</label>
                    <input id="firstname" type="text" name="firstname" value="{{ old('firstname') }}" required autofocus class="w-full rounded border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
                    @error('firstname')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="lastname" class="mb-1 block text-sm font-medium">Lastname</label>
                    <input id="lastname" type="text" name="lastname" value="{{ old('lastname') }}" required class="w-full rounded border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
                    @error('lastname')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full rounded border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="username" class="mb-1 block text-sm font-medium">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required class="w-full rounded border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
                @error('username')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Password</label>
                <div class="relative">
                    <input
                        id="password"
                        type="password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        required
                        class="w-full rounded border border-gray-300 px-3 py-2 pr-24 focus:border-blue-500 focus:outline-none"
                    >
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-gray-600 hover:text-gray-900"
                        x-text="showPassword ? 'Sembunyikan' : 'Lihat'"
                    ></button>
                </div>
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full rounded border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
            </div>

            <button
                type="submit"
                :disabled="submitting"
                class="w-full rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                x-text="submitting ? 'Memproses...' : 'Register Admin'"
            >Register Admin</button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Sudah punya akun admin?
            <a href="{{ route('admin.login') }}" class="font-medium text-blue-600 hover:underline">Login Admin</a>
        </p>
    </div>
</div>
@endsection
