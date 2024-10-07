@extends('emergencia::layouts.bootstrap')

@section('content')
@php
    $datosGenerales = parametroClass()::where('Tipo', 'DATOS_GENERALES')->get();
    $nombre = $datosGenerales->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
    $direccion = $datosGenerales->firstWhere('Codigo', 'DIRECCION')->ValorTexto;
    $telefono = $datosGenerales->firstWhere('Codigo', 'TELEFONO')->ValorTexto;
    $ruc = $datosGenerales->firstWhere('Codigo', 'RUC_EESS')->ValorTexto;


@endphp
<table width="100%">
    <tr>
        <td style="width: 25%; text-align: left;">
            <img src="http://sgh.hospitaljaen.gob.pe/img/logo/logo.png" alt="logo" height="100px">
        </td>
        <td style="width: 50%; text-align: center;">
            <span>{{$nombre}}</span> <br>
            {{-- <span>TEL: {{$telefono}}</span> <br> --}}
            <span>RUC: {{ $ruc }}</span> <br>
            <span>{{$direccion}}</span> <br>
        </td>
        <td style="width: 25%; text-align: right;">
            <img src="http://sgh.hospitaljaen.gob.pe/img/logo/logo.png" alt="logo" height="100px">
        </td>
        
    </tr>
</table>
@endsection