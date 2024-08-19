@php
    $color = $dataset['color'];

    $data = [];
    $data1 = [];

    foreach ($dataset['data'] as $row) {
        $parts = explode("/", $row[1]);
        $x = $row[0];
        $x = floor($x); // redondear al menor entero

        $y = $parts[0];
        $y1 = $parts[1];

        $data[] = [$x, $y];
        $data1[] = [$x, $y1];
    }

    $minValue = $dataset['minValue'];
    $maxValue = $dataset['maxValue'];

    $minCell = $dataset['minCell'];
    $maxCell = $dataset['maxCell'];

    $points = [];
    foreach ($data as $row) {
        if(trim($row[1])==='') continue; // excluye cuando no se toma la presion

        $x = $row[0];
        $currentValue = $row[1];
        $c = interpolar($minValue, $minCell, $maxValue, $maxCell, $currentValue);
        $posX = $x0 + ($x * $wc);
        $posY = $y0 - ($c * $hc);
        // dd($posX, $posY);
        $points[] = [$posX, $posY];
    }

    $pointsText = array_map(function($point) {
        return implode(',', $point);
    }, $points);

    $pointsText = implode(' ', $pointsText);

@endphp

{{-- <polyline points="{{$pointsText}}" stroke="{{$color}}" stroke-width="1.5" fill="none"  /> --}}



@foreach ($points as $point)
    
    @php

        $x = $point[0]+1;
        $y = $point[1];

        $w = 29;
    @endphp

    <rect x="{{$x}}" y="{{$y}}" width="{{$w}}" height="100" style="fill:rgb(135, 135, 135);stroke:rgb(70, 70, 70);stroke-width:1.5;opacity:0.8" />
@endforeach


