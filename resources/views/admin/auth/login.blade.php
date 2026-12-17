@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
<div class="flex min-h-screen items-center justify-center p-6">
    <div class="w-full max-w-md rounded-lg bg-white p-6 shadow">
        <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-gray-500">Panel Admin</p>
        <h1 class="mb-6 text-2xl font-semibold">Login Admin</h1>

        @if (session('status'))
            <div class="mb-4 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('admin.login.store') }}"
            class="space-y-4"
            x-data="{ showPassword: false, submitting: false }"
            @submit="submitting = true"
        >
            @csrf

            <div>
                <label for="username" class="mb-1 block text-sm font-medium">Username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full rounded border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
                >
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
                        autocomplete="current-password"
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

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat saya
            </label>

            <button
                type="submit"
                :disabled="submitting"
                class="w-full rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                x-text="submitting ? 'Memproses...' : 'Login Admin'"
            >Login Admin</button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Belum punya akun admin?
            <a href="{{ route('admin.register') }}" class="font-medium text-blue-600 hover:underline">Register Admin</a>
        </p>
    </div>
</div>
@endsection
