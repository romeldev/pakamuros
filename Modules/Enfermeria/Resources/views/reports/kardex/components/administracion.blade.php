@php
    $hiddenState = isset($hiddenState) && $hiddenState;
    $textColor = isset($textColor) ? $textColor : 'black';
    $text_init = isset($textSup) ? 32 : 15;
    $fontSize = 15;
    $maxWidth = 25;
    $height = 20;
    $spaceIncrement = $fontSize + 1;
    $splitText = splitTextIntoChunks($text, $maxWidth);
    $numLines = count($splitText) + (isset($textSup) ? 1 : 0);
    /*CALC*/
    $textLen = maxTextLen($splitText) + (isset($textSup) ? strlen($textSup) : 0);
    $width = $textLen * 9 + 10;
    $height = $numLines * $spaceIncrement;

    $height = isset($tipo) && $tipo == 'hemoderivado' ? 35 : $height;
    $width = isset($tipo) && $tipo == 'hemoderivado' ? 40 : $width;
    if ($admin->Estado->Representacion == '0') {
        $width += 8.5;
    }
    $styles = 'width: ' . $width . 'px; height: ' . $height . 'px;';
    $slash_ini = $numLines * $spaceIncrement;
    $slah_end = $width;
@endphp
@if (isset($tipo) && $tipo == 'hemoderivado')
    <svg viewBox="0 0 {{ $width }} {{ $height }}" style="{{ $styles }}">
        <text x="7" y="10" font-size="11">
            {{ $admin->FechaHoraInicio->format('H:i') }}
        </text>
        <polygon points="20,10 0,25 40,25" fill="black" />
        <text x="7" y="35" font-size="11">
            {{ optional($admin->FechaHoraFin)->format('H:i') }}
        </text>
    </svg>
@else
    <svg viewBox="0 0 {{ $width }} {{ $height + 5 }}" style="{{ $styles }}">
        {{-- <rect x="0" y="0" width="{{ $width }}" height="{{ $height }}" fill="green" /> --}}
        <text x="0" y="{{ $text_init }}" font-size="{{ $fontSize }}" fill="{{ $textColor }}">
            @foreach ($splitText as $key => $word)
                <tspan x="5" dy="{{ $key == 0 ? 0 : $spaceIncrement }}">
                    {{ $word }}
                </tspan>
            @endforeach
            @if (!$hiddenState && $admin->Estado->Representacion == '0')
                <tspan fill="red" letter-spacing="-1">
                    (0)
                </tspan>
            @endif
            @if (isset($textSup))
                <tspan dy="-15">
                    {{ $textSup }}
                </tspan>
            @endif
        </text>
        @if (!$hiddenState && $admin->Estado->Representacion == '/')
            <line id="line" x1="0" y1="{{ $slash_ini }}" x2="{{ $slah_end }}" y2="4"
                stroke="red" stroke-width="1.5" />
        @endif
        @if (!$hiddenState && $admin->Estado->Representacion == '//')
            <use xlink:href="#line" />
            <use xlink:href="#line" transform="translate(10 0)" />
        @endif
    </svg>
@endif
