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

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-lg bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Total Crew</p>
            <p class="mt-1 text-3xl font-semibold">{{ $crewsCount }}</p>
        </div>

        <div class="rounded-lg bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Total Admin</p>
            <p class="mt-1 text-3xl font-semibold">{{ $adminsCount }}</p>
        </div>

        <div class="rounded-lg bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Total Tiket</p>
            <p class="mt-1 text-3xl font-semibold">{{ $ticketsCount }}</p>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="flex flex-col justify-between gap-4 rounded-xl border border-gray-200 bg-white p-6 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-base font-semibold text-gray-900">Kelola Crew</h3>
                <p class="mt-1 text-sm text-gray-500">Tambah dan kelola data crew Eventix.</p>
            </div>
            <a href="{{ route('admin.crews.index') }}"
               class="w-fit rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800">
                Kelola Crew
            </a>
        </div>

        <div class="flex flex-col justify-between gap-4 rounded-xl border border-gray-200 bg-white p-6 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-base font-semibold text-gray-900">Kelola Tiket</h3>
                <p class="mt-1 text-sm text-gray-500">Atur jenis tiket, harga, dan kuota.</p>
            </div>
            <a href="{{ route('admin.tickets.index') }}"
               class="w-fit rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800">
                Kelola Tiket
            </a>
        </div>
    </div>

    <section class="mt-6 overflow-hidden rounded-lg bg-white shadow">
        <div class="border-b border-gray-200 px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">Daftar Crew</h3>
            <p class="mt-0.5 text-sm text-gray-500">Daftar akun crew yang terdaftar di Eventix.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Username</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">No. HP</th>
                        <th class="px-6 py-3">Identitas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($crews as $crew)
                        <tr>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ trim(($crew->firstname ?? '') . ' ' . ($crew->lastname ?? '')) ?: '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $crew->username ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $crew->email }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $crew->number_phone ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">
                                @if (!empty($crew->identity_file_path))
                                    <a href="{{ asset('storage/' . $crew->identity_file_path) }}" target="_blank"
                                       class="font-medium text-gray-900 underline hover:text-gray-700">
                                        Lihat File
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada data crew.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection