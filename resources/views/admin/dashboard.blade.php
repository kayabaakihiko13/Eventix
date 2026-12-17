@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<header class="bg-white shadow">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Panel Admin</p>
            <h1 class="text-lg font-semibold">Eventix</h1>
        </div>

        <div class="flex items-center gap-4">
            <span class="hidden text-sm text-gray-600 sm:inline">{{ $admin->firstname }} (Admin)</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">Logout</button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto max-w-6xl p-6">
    @if (session('status'))
        <div class="mb-4 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    <h2 class="text-2xl font-semibold">Halo, {{ $admin->firstname }}!</h2>
    <p class="mt-1 text-sm text-gray-600">{{ $admin->email }} &middot; {{ $admin->username }}</p>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-lg bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Total User</p>
            <p class="mt-1 text-3xl font-semibold">{{ $usersCount }}</p>
        </div>

        <div class="rounded-lg bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Total Admin</p>
            <p class="mt-1 text-3xl font-semibold">{{ $adminsCount }}</p>
        </div>
    </div>

    <section class="mt-6 rounded-lg bg-white p-6 shadow">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold">Kelola Crew</h3>
                <p class="mt-1 text-sm text-gray-600">Tambah dan kelola data crew Eventix.</p>
            </div>
            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-500">Segera hadir</span>
        </div>
    </section>
</main>
@endsection
