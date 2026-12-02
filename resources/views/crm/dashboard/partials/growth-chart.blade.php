@php
    $pointList = collect($points ?? [])->values();
    $count = $pointList->count();
    $width = 640;
    $height = 220;
    $padLeft = 40;
    $padRight = 18;
    $padTop = 18;
    $padBottom = 32;
    $innerW = $width - $padLeft - $padRight;
    $innerH = $height - $padTop - $padBottom;
    $maxVal = max((int) $pointList->max('value'), 10);

    $getX = fn (int $i): float => $count > 1
        ? $padLeft + ($i / ($count - 1)) * $innerW
        : $padLeft + ($innerW / 2);

    $getY = fn ($val): float => $padTop + $innerH - (((float) $val / $maxVal) * $innerH);

    $pathSegments = [];
    foreach ($pointList as $i => $pt) {
        $cmd = $i === 0 ? 'M' : 'L';
        $pathSegments[] = sprintf('%s %.1f %.1f', $cmd, $getX($i), $getY($pt['value'] ?? 0));
    }
    $pathD = implode(' ', $pathSegments);
    $areaD = $count > 0
        ? sprintf('%s L %.1f %.1f L %.1f %.1f Z', $pathD, $getX($count - 1), $padTop + $innerH, $getX(0), $padTop + $innerH)
        : '';
    $lastPoint = $pointList->last();
@endphp

@if ($count > 0)
    <svg viewBox="0 0 {{ $width }} {{ $height }}" class="w-100 h-auto" role="img" aria-label="Grafik pertumbuhan pelanggan 12 bulan">
        @for ($idx = 0; $idx <= 4; $idx++)
            @php
                $val = (int) round(($maxVal / 4) * $idx);
                $y = $getY($val);
            @endphp
            <line
                x1="{{ $padLeft }}"
                y1="{{ number_format($y, 1, '.', '') }}"
                x2="{{ $width - $padRight }}"
                y2="{{ number_format($y, 1, '.', '') }}"
                stroke="#E3E7EC"
                @if ($idx > 0) stroke-dasharray="3 3" @endif
                stroke-width="1"
            />
            <text
                x="{{ $padLeft - 8 }}"
                y="{{ number_format($y + 4, 1, '.', '') }}"
                text-anchor="end"
                fill="#727C89"
                font-size="10"
                font-family="IBM Plex Mono, monospace"
            >{{ $val }}</text>
        @endfor

        @if ($areaD !== '')
            <path d="{{ $areaD }}" fill="#19365B" fill-opacity="0.06" />
            <path d="{{ $pathD }}" fill="none" stroke="#19365B" stroke-width="2.2" stroke-linejoin="round" />
        @endif

        @foreach ($pointList as $i => $pt)
            @php
                $cx = number_format($getX($i), 1, '.', '');
                $cy = number_format($getY($pt['value'] ?? 0), 1, '.', '');
            @endphp
            <g class="sn-chart-point">
                <title>{{ $pt['label'] ?? '' }}: {{ $pt['value'] ?? 0 }} pelanggan</title>
                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="14" fill="transparent" />
                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="3.5" fill="#FFFFFF" stroke="#19365B" stroke-width="2" />
                <text x="{{ $cx }}" y="{{ $height - 10 }}" text-anchor="middle" fill="#727C89" font-size="10.5">{{ $pt['label'] ?? '' }}</text>
            </g>
        @endforeach
    </svg>

    <div class="mt-2 px-3 py-2 rounded border bg-light-subtle d-flex align-items-center justify-content-between small">
        <span class="text-secondary">Arahkan kursor pada titik bulan untuk melihat rincian</span>
        <span class="font-mono-code fw-semibold text-primary">
            {{ $lastPoint['label'] ?? 'Bulan Terakhir' }}: {{ $lastPoint['value'] ?? 0 }} pelanggan
        </span>
    </div>
@else
    <div class="text-center text-secondary py-5 small">Belum ada data pertumbuhan pelanggan untuk ditampilkan.</div>
@endif
