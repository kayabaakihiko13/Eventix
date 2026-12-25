@extends('layouts.app')

@section('title', 'Pembelian Tiket - Eventix')

@section('content')
<div class="min-h-screen bg-slate-50 text-slate-900">
    <x-user-header active="transactions" />

    <main class="mx-auto max-w-6xl px-6 py-10">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Riwayat</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Pembelian Tiket</h1>
                <p class="mt-1 text-sm text-slate-500">Semua transaksi tiket milikmu ada di sini.</p>
            </div>
            <a href="{{ route('tickets.index') }}"
               class="inline-flex w-fit items-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-600">
                Beli Tiket
            </a>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($ticketId)
            <div class="mt-6 flex flex-col gap-2 rounded-2xl border border-indigo-100 bg-indigo-50 px-4 py-3 text-sm text-indigo-700 sm:flex-row sm:items-center sm:justify-between">
                <span>Menampilkan transaksi untuk tiket <strong>#{{ $ticketId }}</strong>.</span>
                <a href="{{ route('transactions.index') }}" class="font-semibold text-indigo-700 underline hover:text-indigo-900">
                    Lihat semua transaksi
                </a>
            </div>
        @endif

        <section class="mt-8 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Kode Booking</th>
                            <th class="px-6 py-3">Tiket</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Total</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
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
                                    \App\Enums\TransactionStatus::Pending => 'bg-amber-50 text-amber-700',
                                    \App\Enums\TransactionStatus::Paid => 'bg-emerald-50 text-emerald-700',
                                    \App\Enums\TransactionStatus::Expired => 'bg-slate-100 text-slate-600',
                                    \App\Enums\TransactionStatus::Cancelled => 'bg-red-50 text-red-700',
                                };
                            @endphp
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-6 py-4">
                                    <p class="font-mono text-xs font-semibold text-slate-900">{{ $transaction->kode_booking }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400">{{ $transaction->tanggal_pemesanan?->format('d M Y') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-900">{{ ucfirst($transaction->ticket?->jenis?->value ?? '-') }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $transaction->ticket?->deskripsi ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $transaction->jumlah_tiket }} tiket</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-slate-900">
                                    Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('transactions.show', $transaction) }}"
                                       class="inline-flex items-center rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                    Belum ada transaksi. <a href="{{ route('tickets.index') }}" class="font-semibold text-indigo-600 hover:underline">Beli tiket sekarang</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
@endsection
