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
    <table width="100%">
        <tr>
            {{-- <td>
                <img src="http://sgh.hospitaljaen.gob.pe/img/logo/logo.png" alt="logo" height="100px">
            </td> --}}

            @if ($logoHospital)
                <td>
                    <img src="{{ $logoHospital }}" alt="Logo" style="width: 100px; height: 100px;">
                </td>
            @endif

            <td class="text-center">
                <span>{{$direccion}}</span> <br>
                <span>TEL: {{$telefono}}</span> <br>
                <span>RUC: {{ $ruc }}</span> <br>
            </td>

            @if ($logoRegion)
                <td class="text-right">
                    <img src="{{ $logoRegion }}" alt="Logo" style="width: 100px; height: 100px;">
                </td>
            @endif
        </tr>
    </table>

    <div style="border-top: 1px solid black; margin-top: 10px"></div>
@endsection