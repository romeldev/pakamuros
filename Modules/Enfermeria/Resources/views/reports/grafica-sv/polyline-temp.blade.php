@php
    $color = $dataset['color'];

    $data = $dataset['data'];
    //dd($dataset);
    $minValue = $dataset['minValue'];
    $maxValue = $dataset['maxValue'];

    $minCell = $dataset['minCell'];
    $maxCell = $dataset['maxCell'];

    $points = [];

    foreach ($data as $row) {
        $x = $row[0];
        $currentValue = $row[1];

        // interpolacion lineal
        // $c = $minCell + ((($maxCell - $minCell) / ($maxValue - $minValue)) * ($currentValue - $minValue));
        $c = interpolar($minValue, $minCell, $maxValue, $maxCell, $currentValue);
        // dd([
        //     'minValue' => $minValue,
        //     'minCell' => $minCell,
        //     'currentValue' => $currentValue,
        //     'currentCell' => $c,
        // ]);

        $posX = $x0 + ($x * $wc);
        $posY = $y0 - ($c * $hc);
        // dd($posX, $posY);
        $points[] = [$posX, $posY];
        
    }

    $pointsText = array_map(function($point) {
        return implode(',', $point);
    }, $points);

    $pointsText = implode(' ', $pointsText);
    //dd($points);
@endphp

@foreach ($points as $index => $point)
    @if ($index < count($points)-1)
        <line x1={{ $points[$index][0]}} y1={{ $points[$index][1]}} x2={{ $points[$index+1][0]}} y2={{ $points[$index+1][1] }} stroke="red" stroke-width="2" />
    @endif
@endforeach

@foreach ($points as $point)
    @php
        $cx = $point[0];
        $cy = $point[1];
    @endphp
    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="2" fill="{{ $color }}" />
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

        // $d = "M $firstPointX $firstPointY Q $centerPointX $centerPointY $centerPointX $centerPointY";


        $radius = sqrt(pow($px1 - $px, 2) + pow($py1 - $py, 2)) * 2.5;
    }
@endphp

@if ($firstPoint)
    <path d="
        M {{ $px1 }},{{ $py1 }}
        A {{ $radius }},{{ $radius }} 0 0,1 {{ $px }},{{ $py }}
    " fill="none" stroke="{{$color}}" stroke-width="1" />
@endif