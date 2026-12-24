@extends('layouts.app')

@section('title', 'Verifikasi Email')

@section('content')
<div class="flex min-h-screen items-center justify-center p-6">
    <div class="w-full max-w-md rounded-2xl bg-slate-50 p-6 shadow ring-1 ring-slate-200/70">
        <h1 class="mb-4 text-2xl font-semibold">Verifikasi Email</h1>

        @if (session('status'))
            <div class="mb-4 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <p class="mb-6 text-sm text-gray-600">
            Terima kasih sudah mendaftar! Sebelum mulai, verifikasi email kamu melalui link
            yang baru saja kami kirim. Jika tidak menerima email, klik tombol di bawah untuk mengirim ulang.
        </p>

        <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
            @csrf
            <button type="submit" class="w-full rounded bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full rounded border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Logout
            </button>
        </form>
    </div>
</div>
@endsection
