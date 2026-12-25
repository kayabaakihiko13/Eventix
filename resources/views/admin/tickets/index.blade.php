@extends('layouts.admin')

@section('title', 'Kelola Tiket - Eventix')

@section('content')
<header class="bg-white shadow">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Panel Admin</p>
            <h1 class="text-lg font-semibold text-gray-900">Eventix</h1>
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">
                &larr; Kembali
            </a>
            @if (auth()->check())
                <span class="hidden text-sm text-gray-600 sm:inline">{{ auth()->user()->firstname ?? auth()->user()->name }} (Admin)</span>
            @endif
        </div>
    </div>
</header>

<main class="mx-auto mt-6 max-w-6xl p-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-semibold text-gray-900">Kelola Tiket</h2>
            <p class="mt-1.5 text-sm text-gray-600">Atur jenis tiket, harga, stok, dan status tiket Eventix.</p>
        </div>
        <a href="{{ route('admin.tickets.create') }}"
           class="inline-flex w-fit items-center justify-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800">
            + Tambah Tiket
        </a>
    </div>

    @if (session('success'))
        <div class="mt-6 rounded-lg border border-green-200 bg-green-50 p-3.5 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <section class="mt-6 overflow-hidden rounded-lg bg-white shadow">
        <div class="border-b border-gray-200 px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">Daftar Tiket</h3>
            <p class="mt-0.5 text-sm text-gray-500">Semua jenis tiket yang tersedia.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Jenis</th>
                        <th class="px-6 py-3">Deskripsi</th>
                        <th class="px-6 py-3">Harga</th>
                        <th class="px-6 py-3">Stok</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($tickets as $ticket)
                        @php
                            $jenis = $ticket->jenis->value;
                            $label = match ($jenis) {
                                'student' => 'Student',
                                'regular' => 'Regular',
                                'vip' => 'VIP',
                                default => ucfirst($jenis),
                            };
                            $badge = match ($jenis) {
                                'student' => 'bg-sky-100 text-sky-700',
                                'regular' => 'bg-indigo-100 text-indigo-700',
                                'vip' => 'bg-amber-100 text-amber-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <tr>
                            <td class="px-6 py-4 font-mono text-xs text-gray-500">#{{ $ticket->ticket_id }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $ticket->deskripsi ?: '-' }}</p>
                                <p class="mt-0.5 text-xs text-gray-500">
                                    Crew: {{ $ticket->crew ? trim($ticket->crew->firstname.' '.$ticket->crew->lastname) : '-' }}
                                </p>
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-900">
                                Rp {{ number_format($ticket->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $ticket->stock }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $ticket->status ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $ticket->status ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.tickets.edit', $ticket) }}"
                                       class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST"
                                          onsubmit="return confirm('Hapus tiket ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-500">Belum ada data tiket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
