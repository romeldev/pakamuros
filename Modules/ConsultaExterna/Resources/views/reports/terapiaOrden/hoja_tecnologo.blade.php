@extends('layouts.bootstrap')

@section('content')

{{-- <style>
    @page { margin: 20px; }
    body { margin: 10px; }

    body {
        font-size: 12px !important;
    }
</style> --}}

@php

@endphp
    <div class="row">

        <div class="col-xs-12">
            <table class="table">
                <tr>
                    <th colspan="2" class="text-center">
                        <h3 style="margin-top: 10px">HOJA DE TERAPIA - TECNÓLOGO</h3>
                    </th>
                </tr>
                <tr>
                    <th width="100px">ORDEN:</th>
                    <td>{{ $terapiaOrden->IdOrden }}</td>
                </tr>
                <tr>
                    <th width="100px">ESTADO:</th>
                    <td>{{ $terapiaOrden->EstadoText }}</td>
                </tr>
                <tr>
                    <th width="100px">EVOLUCIÓN:</th>
                    <td>{{ $terapiaOrden->EvolucionText }}</td>
                </tr>
            </table>
        </div>

        <div class="col-xs-12">
            <div class="row">
                @foreach ($terapiaOrden->Sesiones as $sesion)
                    <div class="col-xs-6">
                        <div class="panel-custom">
                            <b>Fecha: </b> {{ $sesion->Fecha->format('d/m/Y') }} <br>
                            <b>Responsable: </b> {{ $sesion->Empleado->ApellidosNombres }} <br>
                            <b>Comentario: </b>{{ $sesion->Comentario }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-xs-12">
            <br>
            <b>OBSERVACIÓN:</b> <br>
            {{ $terapiaOrden->Observacion }}
        </div>

    </div>

    <style>
        .hr-medico {
            border: 1px solid black;
            margin-top: 100px;
            margin-bottom: 0px;
        }

        .panel-custom {
            border: 1px solid rgb(57, 57, 57);
            border-radius: 10px;
            padding: 5px;
            margin-top: 10px;
        }
    </style>
@endsection

