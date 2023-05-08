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

        <div class="col-xs-12 text-center">
            <h3 style="margin-top: 10px">HOJA DE TERAPIA - TECNOLOGO</h3>
        </div>

        <div class="col-xs-12">
            <br>
            <b>ESTADO:</b> {{ $terapiaOrden->EstadoText }}
        </div>
        <div class="col-xs-12">
            <b>EVOLUCIÓN:</b> {{ $terapiaOrden->EvolucionText }}
        </div>
        
        <div class="col-xs-12">
            <div class="row">
                @foreach ($terapiaOrden->Sesiones as $sesion)
                    <div class="col-xs-6">
                        <div class="panel-custom">
                                <b>
                                    FECHA: {{ $sesion->Fecha->format('d/m/Y') }}
                                </b>
                                <br><br><br>

                                <i>
                                    Comentario: {{ $sesion->Comentario }}
                                </i>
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

