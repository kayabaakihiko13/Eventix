@extends('layouts.app')

@section('title', 'Detail Transaksi '.$transaction->kode_booking.' - Eventix')

@section('content')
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
        \App\Enums\TransactionStatus::Expired => 'bg-slate-100 text-slate-600',
        \App\Enums\TransactionStatus::Cancelled => 'bg-red-100 text-red-700',
    };
    $jenis = $transaction->ticket?->jenis?->value;
    $jenisLabel = match ($jenis) {
        'student' => 'Student',
        'regular' => 'Regular',
        'vip' => 'VIP',
        default => $jenis ? ucfirst($jenis) : '-',
    };
@endphp

<div class="min-h-screen bg-slate-50 text-slate-900">
    <x-user-header active="transactions" />

    <main class="mx-auto max-w-4xl px-6 py-10">
        <a href="{{ route('transactions.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
            &larr; Kembali ke Pembelian
        </a>
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <article class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80">
            <div class="flex flex-col gap-4 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Kode Booking</p>
                    <p class="mt-1 font-mono text-xl font-extrabold tracking-wider text-slate-900">{{ $transaction->kode_booking }}</p>
                </div>
                <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <div class="p-6">
                <h2 class="text-lg font-bold text-slate-900">{{ $transaction->ticket?->deskripsi ?: 'Tiket '.$jenisLabel }}</h2>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Jenis Tiket</p>
                        <p class="mt-1 text-base font-semibold text-slate-900">{{ $jenisLabel }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Tanggal Pemesanan</p>
                        <p class="mt-1 text-base font-semibold text-slate-900">{{ $transaction->tanggal_pemesanan?->format('d M Y') ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Jumlah Tiket</p>
                        <p class="mt-1 text-base font-semibold text-slate-900">{{ $transaction->jumlah_tiket }} tiket</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Harga Satuan</p>
                        <p class="mt-1 text-base font-semibold text-slate-900">Rp {{ number_format($transaction->harga_satuan, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Subtotal</p>
                        <p class="mt-1 text-base font-semibold text-slate-900">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Diskon</p>
                        <p class="mt-1 text-base font-semibold text-slate-900">Rp {{ number_format($transaction->diskon, 0, ',', '.') }}</p>
                    </div>

                    @if ($transaction->asal_universitas || $transaction->nomor_mahasiswa)
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Asal Universitas</p>
                            <p class="mt-1 text-base font-semibold text-slate-900">{{ $transaction->asal_universitas ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Nomor Mahasiswa</p>
                            <p class="mt-1 text-base font-semibold text-slate-900">{{ $transaction->nomor_mahasiswa ?: '-' }}</p>
                        </div>
                    @endif
                </div>

                <div class="mt-6 flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-4">
                    <p class="text-sm font-semibold text-slate-600">Total Bayar</p>
                    <p class="text-2xl font-extrabold text-indigo-600">Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</p>
                </div>
            </div>
        </article>

        @if ($transaction->status === \App\Enums\TransactionStatus::Pending)
            <section class="mt-6 grid gap-6 lg:grid-cols-[1fr_320px]">
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                    <h3 class="text-base font-bold text-slate-900">Unggah Bukti Pembayaran</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Transfer ke rekening <span class="font-semibold text-slate-700">BCA 1234567890 a.n. Eventix</span>,
                        lalu unggah bukti transfer (JPG/PNG/PDF maks. 2 MB).
                    </p>

                    <form action="{{ route('transactions.proof.update', $transaction) }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="bukti_pembayaran" class="mb-1.5 block text-sm font-medium text-slate-700">File Bukti</label>
                            <input id="bukti_pembayaran" type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf" required
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        </div>
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-600">
                            Kirim Bukti Pembayaran
                        </button>
                    </form>

                    @if ($transaction->bukti_pembayaran)
                        <div class="mt-4 rounded-xl bg-slate-50 p-3 text-sm text-slate-600">
                            Bukti sudah diunggah:
                            <a href="{{ route('transactions.proof.show', $transaction) }}"
                               class="font-semibold text-indigo-600 hover:underline">Buka halaman bukti</a>
                        </div>
                    @endif
                </div>

                <aside class="rounded-3xl bg-amber-50 p-6 ring-1 ring-amber-100">
                    <h3 class="text-sm font-bold text-amber-800">Menunggu Verifikasi</h3>
                    <p class="mt-2 text-xs leading-relaxed text-amber-700">
                        Admin akan memeriksa bukti pembayaranmu. Setelah diverifikasi, status transaksi berubah menjadi
                        Lunas dan tiket aktif.
                    </p>
                </aside>
            </section>
        @elseif ($transaction->status === \App\Enums\TransactionStatus::Paid)
            <section class="mt-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-emerald-200">
                <div class="flex items-center gap-2 text-emerald-700">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500 text-white">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </span>
                    <h3 class="text-base font-bold">Pembayaran Terverifikasi &middot; Tiket Aktif</h3>
                </div>
                <p class="mt-2 text-sm text-slate-600">
                    Tunjukkan kode booking dan barcode berikut ke petugas saat check-in di venue.
                </p>
                <div class="mt-5 max-w-sm">
                    <x-barcode :code="$transaction->kode_booking" />
                </div>
                <p class="mt-3 text-xs text-slate-500">Jumlah tiket aktif: {{ $transaction->jumlah_tiket }} tiket</p>
            </section>
        @else
            <section class="mt-6 rounded-3xl bg-red-50 p-6 ring-1 ring-red-100">
                <h3 class="text-sm font-bold text-red-700">Transaksi {{ $statusLabel }}</h3>
                <p class="mt-2 text-xs leading-relaxed text-red-600">
                    Transaksi ini tidak dapat diproses. Silakan buat pemesanan baru jika masih membutuhkan tiket.
                </p>
            </section>
        @endif

        @if ($transaction->bukti_pembayaran && $transaction->status !== \App\Enums\TransactionStatus::Pending)
            <div class="mt-4 text-sm text-slate-500">
                Bukti pembayaran:
                <a href="{{ route('transactions.proof.show', $transaction) }}"
                   class="font-semibold text-indigo-600 hover:underline">Buka halaman bukti</a>
            </div>
        @endif
    </main>
</div>
@endsection
