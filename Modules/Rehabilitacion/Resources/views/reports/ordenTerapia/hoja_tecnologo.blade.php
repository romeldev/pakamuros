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

        @php

            $atencion = $ordenTerapia->Atencion;
            $paciente = $atencion->Paciente;
            
            // dd( $paciente->toArray() );
        @endphp

        <div class="col-xs-12">
            <table class="table" style="margin-bottom:0;">
                <tr>
                    <th colspan="2" class="text-center">
                        <h3 style="margin-top: 10px">HOJA DE TERAPIA - TECNÓLOGO</h3>
                    </th>
                </tr>
                <tr>
                    <th width="100px">PACIENTE:</th>
                    <td>
                        {{ $paciente->ApellidosNombres }}
                        <b style="margin-left: 20px;">EDAD:</b>
                        {{$paciente->EdadText}}
                    </td>
                </tr>
                <tr>
                    <th width="100px">HISTORIA:</th>
                    <td>
                        {{ $paciente->NroHistoriaClinica }}
                        <b style="margin-left: 20px;">{{ $paciente->DocIdentidad->Descripcion }}:</b>
                        {{$paciente->NroDocumento}}
                    </td>
                </tr>
                <tr>
                    <th width="100px">ORDEN:</th>
                    <td>{{ $ordenTerapia->IdOrdenTerapia }}</td>
                </tr>
                <tr>
                    <th width="100px">ESTADO:</th>
                    <td>{{ $ordenTerapia->EstadoText }}</td>
                </tr>
                <tr>
                    <th width="100px">EVOLUCIÓN:</th>
                    <td>{{ $ordenTerapia->EvolucionText }}</td>
                </tr>
                <tr>
                    <th width="100px">PROCEDIMIENTOS:</th>
                    <td>
                        <ul style="padding-left: 0px; list-style-type: none;">
                            @foreach ($ordenTerapia->Procedimientos as $procedimientos)
                            <li>{{ $procedimientos->Codigo.' - '.$procedimientos->Descripcion }}</li>
                            @endforeach
                        </ul>
                    </td>
                </tr>
            </table>
        </div>

        <div class="col-xs-12">
            <b>SESIONES:</b>
            <div class="row">
                @foreach ($ordenTerapia->Sesiones as $sesion)
                    <div class="col-xs-12">
                        <div class="panel-custom">
                            <b>Fecha: </b> {{ $sesion->Fecha->format('d/m/Y') }} <br>
                            <b>Responsable: </b> {{ $sesion->Empleado->ApellidosNombres }} <br>
                            <b>Estado: </b>{{ $sesion->Estado == 0 ? 'CANCELADO' : ($sesion->Estado == 2 ? 'EJECUTADO' : '') }}<br>
                            <b>Comentario: </b>{{ $sesion->Estado == 0 ? ($sesion->MotivoAusencia ?? 'Sin motivo') : ($sesion->Comentario ?? 'Sin comentario') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-xs-12">
            <br>
            <b>OBSERVACIÓN:</b> <br>
            {{ $ordenTerapia->Observacion }}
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

