@extends('layouts.oficio')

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
            <td class="text-left" width="150px">
                <img src="{{ $logoHospital }}" alt="logo" height="100px">
            </td>
            <td class="text-center">
                <br>
                <span style="font-size: 18px" class="text-bold">{{$nombre}}</span> <br>
                <span>{{$direccion}}</span> <br>
                <span>TEL: {{$telefono}}</span> <br>
                <span>RUC: {{ $ruc }}</span> <br>
            </td>
            <td class="text-right" width="150px">
                <img src="{{ $logoRegion }}" alt="logo" height="100px">
            </td>
        </tr>
    </table>
    <div class="line"></div>
@endsection