@props([
    'active' => null,
    'noPrint' => false,
])

@php
    $authUser = auth()->user();
    $dashboardUrl = $authUser && method_exists($authUser, 'isAdmin') && $authUser->isAdmin()
        ? route('admin.dashboard')
        : route('dashboard');

    $navItems = [
        'dashboard' => ['label' => 'Dashboard', 'href' => route('dashboard')],
        'my-tickets' => ['label' => 'Tiket Saya', 'href' => route('dashboard').'#tiket'],
        'tickets' => ['label' => 'Beli Tiket', 'href' => route('tickets.index')],
        'transactions' => ['label' => 'Pembelian', 'href' => route('transactions.index')],
    ];
@endphp

<header class="{{ $noPrint ? 'no-print ' : '' }}sticky top-0 z-50 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-6 py-4">
        <a href="{{ $dashboardUrl }}" class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-indigo-500 to-fuchsia-500 text-white shadow-lg shadow-indigo-500/30">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                </svg>
            </span>
            <span class="text-lg font-bold tracking-tight text-white">Eventix</span>
        </a>

        <nav class="hidden items-center gap-7 text-sm font-medium md:flex">
            @foreach ($navItems as $key => $item)
                <a href="{{ $item['href'] }}"
                   class="{{ $active === $key ? 'text-white' : 'text-slate-300 transition hover:text-white' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            <div class="hidden items-center gap-2.5 sm:flex">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-500/20 text-sm font-bold text-indigo-200 ring-1 ring-white/10">
                    {{ strtoupper(substr($authUser?->firstname ?? 'U', 0, 1)) }}
                </span>
                <span class="text-sm text-slate-200">{{ $authUser?->firstname }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-xl border border-white/15 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-white/30 hover:text-white">
                    Keluar
                </button>
            </form>
        </div>
    </div>

    <nav class="flex items-center gap-5 overflow-x-auto border-t border-white/10 px-6 py-2.5 text-sm font-medium md:hidden">
        @foreach ($navItems as $key => $item)
            <a href="{{ $item['href'] }}"
               class="whitespace-nowrap {{ $active === $key ? 'text-white' : 'text-slate-300' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</header>
