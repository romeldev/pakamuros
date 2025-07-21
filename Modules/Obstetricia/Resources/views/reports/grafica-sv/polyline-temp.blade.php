@php
    $color = $dataset['color'];
    $maxColor = $dataset['maxColor'];

    $data = $dataset['data'];

    $minValue = $dataset['minValue'];
    $maxValue = $dataset['maxValue'];

    $minCell = $dataset['minCell'];
    $maxCell = $dataset['maxCell'];

    $maxColorValue = $dataset['maxColorValue'];

    $points = [];

    foreach ($data as $row) {
        $x = $row[0];
        $currentValue = $row[1];

        $c = interpolar($minValue, $minCell, $maxValue, $maxCell, $currentValue);

        $posX = $x0 + ($x * $wc);
        $posY = $y0 - ($c * $hc);

        $colorLine = floatval($currentValue ) > $maxColorValue ? $maxColor : $color;
        $points[] = [$posX, $posY, $colorLine];
        
    }

    $pointsText = array_map(function($point) {
        return implode(',', $point);
    }, $points);

    $pointsText = implode(' ', $pointsText);
@endphp

@foreach ($points as $index => $point)
    @if ($index < count($points)-1)
        @php
            $colorLine = $points[$index+1][2];
            $x1 = $points[$index][0];
            $y1 = $points[$index][1];
            $x2 = $points[$index+1][0];
            $y2 = $points[$index+1][1];
        @endphp
        <line x1={{ $x1}} y1={{ $y1 }} x2={{ $x2 }} y2={{ $y2 }} stroke={{ $colorLine }} stroke-width="1.5" fill="none" />
    @endif
@endforeach

@foreach ($points as $point)
    @php
        $cx = $point[0];
        $cy = $point[1];
        $colorPoint = $point[2];
    @endphp
    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="2" fill={{ $colorPoint }} />
@endforeach


{{-- dibujar arco con svg desde la el primer punto hacia el centro del circulo --}}
@php
    $centerPoint = $dataset['center'];

    $firstPoint = $points[0]?? null;

    if($firstPoint) {
        $px1 = $firstPoint[0];
        $py1 = $firstPoint[1];

        $px = $centerPoint[0] + 8;
        $py = $centerPoint[1];
        $colorLine = $firstPoint[2];

        $radius = sqrt(pow($px1 - $px, 2) + pow($py1 - $py, 2)) * 2.5;
    }
@endphp

@if ($firstPoint)
    <path d="
        M {{ $px1 }},{{ $py1 }}
        A {{ $radius }},{{ $radius }} 0 0,1 {{ $px }},{{ $py }}
    " fill="none" stroke={{ $colorLine }} stroke-width="1" />
@endif