@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<header class="bg-white shadow">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
        <h1 class="text-lg font-semibold">Eventix</h1>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">Logout</button>
        </form>
    </div>
</header>

<main class="mx-auto max-w-5xl p-6">
    @if (session('status'))
        <div class="mb-4 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    <h2 class="text-2xl font-semibold">Halo, {{ $user->firstname }}!</h2>
    <p class="mt-1 text-sm text-gray-600">{{ $user->email }} &middot; {{ $user->username }}</p>

    <div class="mt-6 rounded-lg bg-white p-6 shadow">
        <p class="text-sm text-gray-600">
            Dashboard user sudah aktif. Fitur tiket dan transaksi akan ditambahkan di tahap berikutnya.
        </p>
    </div>
</main>
@endsection
