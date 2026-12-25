@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran - Crew Eventix')

@section('content')
@php
    $crew = auth('crew')->user();
@endphp

<header class="bg-white shadow">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Panel Crew</p>
            <h1 class="text-lg font-semibold text-gray-900">Eventix</h1>
        </div>
        <div class="flex items-center gap-4">
            <span class="hidden text-sm text-gray-600 sm:inline">{{ $crew?->firstname }} (Crew)</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">Logout</button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto max-w-6xl p-6">
    <div>
        <h2 class="text-2xl font-semibold text-gray-900">Verifikasi Pembayaran</h2>
        <p class="mt-1.5 text-sm text-gray-600">Periksa bukti pembayaran lalu verifikasi atau tolak transaksi.</p>
    </div>

    @if (session('success'))
        <div class="mt-6 rounded-lg border border-green-200 bg-green-50 p-3.5 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-lg bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Menunggu Verifikasi</p>
            <p class="mt-1 text-3xl font-semibold">{{ $pendingCount }}</p>
        </div>
        <div class="rounded-lg bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Lunas</p>
            <p class="mt-1 text-3xl font-semibold">{{ $paidCount }}</p>
        </div>
        <div class="rounded-lg bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Ditolak</p>
            <p class="mt-1 text-3xl font-semibold">{{ $cancelledCount }}</p>
        </div>
    </div>

    <section class="mt-6 overflow-hidden rounded-lg bg-white shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Kode Booking</th>
                        <th class="px-6 py-3">Pembeli</th>
                        <th class="px-6 py-3">Tiket</th>
                        <th class="px-6 py-3">Jumlah</th>
                        <th class="px-6 py-3">Total</th>
                        <th class="px-6 py-3">Bukti</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($transactions as $transaction)
                        @php
                            $status = $transaction->status;
                            $statusLabel = match ($status) {
                                \App\Enums\TransactionStatus::Pending => 'Menunggu Verifikasi',
                                \App\Enums\TransactionStatus::Paid => 'Lunas',
                                \App\Enums\TransactionStatus::Expired => 'Kedaluwarsa',
                                \App\Enums\TransactionStatus::Cancelled => 'Ditolak',
                            };
                            $statusClass = match ($status) {
                                \App\Enums\TransactionStatus::Pending => 'bg-amber-100 text-amber-700',
                                \App\Enums\TransactionStatus::Paid => 'bg-emerald-100 text-emerald-700',
                                \App\Enums\TransactionStatus::Expired => 'bg-gray-100 text-gray-600',
                                \App\Enums\TransactionStatus::Cancelled => 'bg-red-100 text-red-700',
                            };
                        @endphp
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-mono text-xs font-semibold text-gray-900">{{ $transaction->kode_booking }}</p>
                                <p class="mt-0.5 text-xs text-gray-500">{{ $transaction->tanggal_pemesanan?->format('d M Y') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ trim(($transaction->user?->firstname ?? '').' '.($transaction->user?->lastname ?? '')) ?: '-' }}</p>
                                <p class="mt-0.5 text-xs text-gray-500">{{ $transaction->user?->email ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $transaction->ticket ? ucfirst($transaction->ticket->jenis->value) : '-' }}</p>
                                <p class="mt-0.5 text-xs text-gray-500">{{ $transaction->ticket?->deskripsi ?? '-' }}</p>
                                @if ($transaction->asal_universitas || $transaction->nomor_mahasiswa)
                                    <p class="mt-0.5 text-xs text-gray-500">
                                        {{ $transaction->asal_universitas ?? '-' }} &middot; {{ $transaction->nomor_mahasiswa ?? '-' }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $transaction->jumlah_tiket }} tiket</td>
                            <td class="px-6 py-4 font-semibold text-gray-900">
                                Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @if ($transaction->bukti_pembayaran)
                                    <a href="{{ route('transactions.proof.show', $transaction) }}"
                                       class="text-xs font-medium text-gray-900 underline hover:text-gray-700">
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">Belum ada</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($transaction->status === \App\Enums\TransactionStatus::Pending)
                                    <div class="flex justify-end gap-2">
                                        <form action="{{ route('crew.transactions.update', $transaction) }}" method="POST"
                                              onsubmit="return confirm('Verifikasi pembayaran ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ \App\Enums\TransactionStatus::Paid->value }}">
                                            <button type="submit"
                                                    class="rounded-md bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-emerald-700">
                                                Verifikasi
                                            </button>
                                        </form>
                                        <form action="{{ route('crew.transactions.update', $transaction) }}" method="POST"
                                              onsubmit="return confirm('Tolak transaksi ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ \App\Enums\TransactionStatus::Cancelled->value }}">
                                            <button type="submit"
                                                    class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <p class="text-right text-xs text-gray-400">-</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-gray-500">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
