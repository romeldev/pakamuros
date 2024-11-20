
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

        $nombreAnio = parametroClass()::where('Codigo', 'NOMBRE_ANIO')->first();
        $nombreAnio = $nombreAnio? $nombreAnio->ValorTexto: '';
    @endphp

    <table border="0" width="100%">
        <tr>
            <td class="text-center" width="200px">
                {{-- <img src="{{asset('img/logo/escudo.png') }}" width="100" height="80" /> --}}
                <img src="{{imgInLine('img/logo/escudo.png')}}" width="100" height="80" />
            </td>
            <td class="text-center">
                GOBIRNO REGIONAL DE CAJAMARCA<br/>
                DIRECCIÓN REGIONAL DE SALUD<br/>
                HOSPITAL GENERAL DE JAÉN<br/>
                {{-- DEPARTANMENTO DE ENFERMERIA<br/> --}}
                <span class="nombre-anio">
                    {{$nombreAnio}}
                </span>
            </td>
            <td class="text-center" width="200px">
                {{-- <img src="{{asset('img/logo/grc.png') }}" width="100" height="80" /> --}}
                <img src="{{imgInLine('img/logo/grc.png')}}" width="100" height="80" />
            </td>
        </tr>
    </table>


    <hr>
@endsection
