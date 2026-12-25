@extends('layouts.admin')

@section('title', 'Edit Tiket - Eventix')

@section('content')
<header class="bg-white shadow">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Panel Admin</p>
            <h1 class="text-lg font-semibold text-gray-900">Eventix</h1>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.tickets.index') }}" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">
                &larr; Kembali
            </a>
        </div>
    </div>
</header>

<main class="mx-auto mt-6 max-w-6xl p-6">
    <div>
        <h2 class="text-2xl font-semibold text-gray-900">Edit Tiket</h2>
        <p class="mt-1.5 text-sm text-gray-600">Perbarui informasi tiket #{{ $ticket->ticket_id }}.</p>
    </div>

    <section class="mt-8 rounded-lg bg-white p-6 shadow">
        <form action="{{ route('admin.tickets.update', $ticket) }}" method="POST" class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @csrf
            @method('PUT')
            @include('admin.tickets._form')
            <div class="flex justify-end pt-2 md:col-span-2">
                <button type="submit"
                        class="rounded-lg bg-gray-900 px-5 py-2 text-sm font-medium text-white transition hover:bg-gray-800">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</main>
@endsection
