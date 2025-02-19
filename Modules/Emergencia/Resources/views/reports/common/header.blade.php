<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>REPORT - HEADER</title>
    {!! cssInline('css/oficio.css') !!}
</head>
<body>
@extends('emergencia::layouts.bootstrap')

@section('content')
@php
    $datosGenerales = parametroClass()::where('Tipo', 'DATOS_GENERALES')->get();
    $nombre = $datosGenerales->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
    $direccion = $datosGenerales->firstWhere('Codigo', 'DIRECCION')->ValorTexto;
    $telefono = $datosGenerales->firstWhere('Codigo', 'TELEFONO')->ValorTexto;
    $ruc = $datosGenerales->firstWhere('Codigo', 'RUC_EESS')->ValorTexto;
    $logoHospital = logoHospital('base64');
    $logoRegion = logoRegion('base64');
@endphp
    {{-- <table width="100%">
        <tr>
            <td>
                {{-- <img src="http://sgh.hospitaljaen.gob.pe/img/logo/logo.png" alt="logo" height="100px">
                <img src="{{ imgInline('img/logo/logo.png') }}" alt="logo" height="100px">
            </td>
            <td class="text-right">
                <span>{{$direccion}}</span> <br>
                <span>TEL: {{$telefono}}</span> <br>
                <span>RUfdC: {{ $ruc }}</span> <br>
            </td>
        </tr>
    </table> --}}
    <table width="100%">
        <tr>
            <td width="100px" class="text-center">
                <img src="{{ $logoHospital }}" alt="logo" height="80px">
            </td>
            <td class="text-center">
                <div style="font-size: 18px; font-family: 'Verdana', sans-serif; font-weight: bold;"><strong>{{$nombre}}</strong></div>
                <div style="font-size: 12px; font-family: 'Verdana', sans-serif;">{{$direccion}}</div>
                <div style="font-size: 12px; font-family: 'Verdana', sans-serif;">TEL: {{$telefono}}</div>
                <div style="font-size: 12px; font-family: 'Verdana', sans-serif;">RUC: {{ $ruc }}</div>
            </td>
            <td width="100px" class="text-center">
                <img src="{{ $logoRegion }}" alt="logo" height="80px">
            </td>
        </tr>
    </table>
    <div class="line" style="margin-top: 5px;"></div>
@endsection
</body>
</html>
