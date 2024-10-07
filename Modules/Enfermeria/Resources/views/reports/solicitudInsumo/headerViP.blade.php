@extends('emergencia::layouts.bootstrap')

@section('content')
@php
    // $datosGenerales = parametroClass()::where('Tipo', 'DATOS_GENERALES')->get();
    // $nombre = $datosGenerales->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
    // $direccion = $datosGenerales->firstWhere('Codigo', 'DIRECCION')->ValorTexto;
    // $telefono = $datosGenerales->firstWhere('Codigo', 'TELEFONO')->ValorTexto;
    // $ruc = $datosGenerales->firstWhere('Codigo', 'RUC_EESS')->ValorTexto;
    $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
        $getValue = function($codigo) use($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };
        $nombre =  $getValue('NOMBRE');
        $ruc =  $getValue('RUC_EESS');
        $direccion =  $getValue('DIRECCION');
        $telefono =  $getValue('TELEFONO');
        $logoHospital = logoHospital('base64'); 


@endphp
<table width="100%">
    <tr>
        <td style="width: 25%; text-align: left;">
            {{-- <img src="http://sgh.hospitaljaen.gob.pe/img/logo/logo.png" alt="logo" height="100px"> --}}
            @if ($logoHospital)
            <img src="{{ $logoHospital }}" alt="logo" height="100px">
        @endif
        </td>
        <td width="80%" class="title-general text-center">
            <span>{{$nombre}}</span> <br>
            {{-- <span>TEL: {{$telefono}}</span> <br> --}}
            <span>RUC: {{ $ruc }}</span> <br>
            <span>{{$direccion}}</span> <br>
        </td>
        <td style="width: 25%; text-align: right;">
            @if ($logoHospital)
            <img src="{{ $logoHospital }}" alt="logo" height="100px">
        @endif
            {{-- <img src="http://sgh.hospitaljaen.gob.pe/img/logo/logo.png" alt="logo" height="100px"> --}}
        </td>
        
    </tr>
</table>
@endsection