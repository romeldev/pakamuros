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

    <table class="table">
        <tr>
            <th colspan="2" class="text-center">
                <h3 style="margin-top: 10px">HOJA DE TERAPIA - MÉDICO</h3>
            </th>
        </tr>
        <tr>
            <th width="100px">FECHA:</th>
            <td>
                {{ $ordenTerapia->Fecha->format('d/m/Y H:i A') }}
                <b style="margin-left: 20px;">CUENTA: </b> {{ $ordenTerapia->Atencion->IdCuenta }}
                <b style="margin-left: 20px;">ORDEN: </b> {{ $ordenTerapia->IdOrden }}
            </td>
        </tr>
        <tr>
            <th>PACIENTE:</th>
            <td>
                {{ $ordenTerapia->Atencion->Paciente->ApellidosNombres }} -
                ({{ $ordenTerapia->Atencion->EdadText }}) -
                HC:{{ $ordenTerapia->Atencion->Paciente->NroHistoria }}
            </td>
        </tr>
        <tr>
            <th>DOCUMENTO:</th>
            <td>{{ $ordenTerapia->Atencion->Paciente->DocIdentidad->Descripcion }} - {{ $ordenTerapia->Atencion->Paciente->NroDocumento}}</td>
        </tr>
        <tr>
            <th>TERAPIA:</th>
            <td>{{ $ordenTerapia->Terapia->Descripcion }}</td>
        </tr>
        <tr>
            <th>PROCEDIMIENTOS:</th>
            <td>
                <ul style="padding-left: 0px; list-style-type: none;">
                    @foreach ($ordenTerapia->Procedimientos as $procedimientos)
                    <li>{{ $procedimientos->Codigo.' - '.$procedimientos->Descripcion }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <th>N° SESIONES:</th>
            <td>{{ $ordenTerapia->Cantidad }}</td>
        </tr>
        <tr>
            <th>FRECUENCIA:</th>
            <td>{{ $ordenTerapia->Frecuencia }}</td>
        </tr>
        <tr>
            <th>DIAGNÓSTICOS:</th>
            <td>
                <ul style="padding-left: 0px;">
                    @foreach ($ordenTerapia->Atencion->AtencionDiagnosticos as $dx)
                    <li>{{ $dx->Diagnostico->CodigoNombre }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <th>INDICACIONES:</th>
            <td>{{ $ordenTerapia->Indicaciones }}</td>
        </tr>

        <tfoot>
            <tr>
                <td colspan="2">
                    <div style="width: 300px; background: none; margin: 0 auto;" class="text-center">
                        <hr class="hr-medico">
                        {{ $ordenTerapia->Medico->Empleado->ApellidosNombres }} <br>
                        CMP: {{ $ordenTerapia->Medico->Colegiatura }}
                    </div>
                </td>
            </tr>
        </tfoot>
    </table>

    <style>
        .hr-medico {
            border: 1px solid black;
            margin-top: 100px;
            margin-bottom: 0px;
        }
    </style>
@endsection

