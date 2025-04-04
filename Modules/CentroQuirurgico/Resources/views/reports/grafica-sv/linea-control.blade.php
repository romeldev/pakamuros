@php
    $x = 9*$wc - 15;
    // $x1 = 30*$wc;
    $x1 = 50*$wc;

    $y = 21*$hc;
@endphp

{{-- <line x1="{{$x}}" y1="{{$y}}" x2="{{$x1}}" y2="{{$y}}" style="stroke:rgb(187, 0, 0);stroke-width:3" /> --}}
<line x1="{{$x}}" y1="{{$y}}" x2="{{$x1}}" y2="{{$y}}" style="stroke:rgb(187, 0, 0);stroke-width:3" />