@props(['code'])

@php
    $normalized = preg_replace('/[^A-Z0-9]/', '', strtoupper($code));
    $pattern = [2, 1, 1, 3, 2, 1, 2, 2, 1, 3, 1, 2];
    $bars = [];
    $cursor = 0;

    foreach (str_split($normalized) as $index => $character) {
        $seed = (ord($character) + ($index * 7)) % count($pattern);
        $width = $pattern[$seed];
        $gap = $pattern[($seed + 4) % count($pattern)];

        $bars[] = ['x' => $cursor, 'width' => $width];
        $cursor += $width + $gap;
    }

    $totalWidth = max($cursor, 1);
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200 bg-white p-4']) }}>
    <svg viewBox="0 0 {{ $totalWidth }} 44" preserveAspectRatio="none" class="h-24 w-full text-slate-900" role="img" aria-label="Barcode {{ $code }}">
        @foreach ($bars as $bar)
            <rect x="{{ $bar['x'] }}" y="0" width="{{ $bar['width'] }}" height="44" fill="currentColor" />
        @endforeach
    </svg>
    <p class="mt-2 text-center font-mono text-sm font-bold tracking-[0.3em] text-slate-700">{{ $code }}</p>
</div>
