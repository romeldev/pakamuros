
@extends('emergencia::layouts.bootstrap')

@section('content')

    <style>
        /* texto en cursiva */
        .nombre-anio {
            font-style: italic;
            border-top: 1px solid #000;
        }
    </style>

    @php
        $datosGenerales = parametroClass()::where('Tipo', 'DATOS_GENERALES')->get();
        $nombre = $datosGenerales->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
        $direccion = $datosGenerales->firstWhere('Codigo', 'DIRECCION')->ValorTexto;
        $telefono = $datosGenerales->firstWhere('Codigo', 'TELEFONO')->ValorTexto;
        $ruc = $datosGenerales->firstWhere('Codigo', 'RUC_EESS')->ValorTexto;
    @endphp

    <table border="0" width="100%">
        <tr>
            <td class="text-right">
                {{$nombre}}<br/>
                {{$direccion}}<br/>
                RUC: {{$telefono}}<br/>
            </td>
            <td class="text-center" width="200px">
                {{-- <img src="{{asset('img/logo/logo-ticket-exact.png') }}" width="150" /> --}}
                <img src="{{imgInLine('img/logo/logo-ticket-exact.png')}}" width="150" />
            </td>
        </tr>
    </table>
@endsection
