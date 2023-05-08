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
            <td width="100px" class="text-center">
                <img src="{{asset('img/logo/logo-ticket-single.png')}}" alt="logo" height="100px">
            </td>
            <td class="text-center">
                <span>{{$nombre}}</span> <br>
                <span>{{$direccion}}</span> <br>
                <span>TEL: {{$telefono}}</span> <br>
                <span>RUC: {{ $ruc }}</span> <br>
            </td>
            <td width="100px" class="text-center">
                <img src="{{asset('img/logo/grc.png')}}" alt="logo" height="100px">
            </td>
        </tr>
    </table>
@endsection
