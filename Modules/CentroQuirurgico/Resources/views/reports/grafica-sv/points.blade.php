@php
    $color = $dataset['color'];

    $data = $dataset['data'];

    dd($data);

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

@endphp

<polyline points="{{$pointsText}}" stroke="{{$color}}" stroke-width="1" fill="none"  />