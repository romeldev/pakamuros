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
            <h3 style="margin-top: 10px">HOJA DE TERAPIA</h3>
        </div>

        <div class="col-xs-12">
            <b>FECHA:</b> {{ $terapiaPlan->Fecha->format('d/m/Y H:i A') }}
        </div>

        <div class="col-xs-10">
            <b>PACIENTE:</b> {{ $terapiaPlan->Atencion->Paciente->ApellidosNombres }}
        </div>
        <div class="col-xs-2">
            <b>EDAD:</b> {{ $terapiaPlan->Atencion->EdadText }}
        </div>
        <div class="col-xs-6">
            <b>DOCUMENTO:</b> {{ $terapiaPlan->Atencion->Paciente->DocIdentidad->Descripcion }} - {{ $terapiaPlan->Atencion->Paciente->NroDocumento}}
        </div>
        <div class="col-xs-6">
            <b>HC:</b> {{ $terapiaPlan->Atencion->Paciente->NroHistoria }}
        </div>

        <div class="col-xs-12">
            <ul style="padding-left: 0px;">
                <b>DX:</b> <br>
                @foreach ($terapiaPlan->Atencion->AtencionDiagnosticos as $dx)
                <li>{{ $dx->Diagnostico->CodigoNombre }}</li>
                @endforeach
            </ul>
        </div>

        <div class="col-xs-12">
            <table class="table table-condensed">
                <thead>
                    <tr>
                        <th>TIPO</th>
                        <th>TERAPIA</th>
                        <th>CODIGO</th>
                        <th class="text-center">SESSIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($terapiaPlan->Terapias as $terapia)
                        <tr>
                            <td>{{ $terapia->TipoTerapia->Descripcion }}</td>
                            <td>{{ $terapia->Descripcion }}</td>
                            <td>{{ $terapia->Codigo }}</td>
                            <td class="text-center">{{ $terapia->pivot->Cantidad }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="col-xs-12">
            <b>INDICACIONES:</b> <br>
            {{ $terapiaPlan->Indicaciones }}
        </div>

        <div class="col-xs-12">
            <div style="width: 300px; background: none; margin: 0 auto;" class="text-center">
                <hr class="hr-medico">
                {{ $terapiaPlan->Medico->Empleado->ApellidosNombres }} <br>
                CMP: {{ $terapiaPlan->Medico->Colegiatura }}
            </div>
        </div>
    </div>

    <style>
        .hr-medico {
            border: 1px solid black;
            margin-top: 100px;
            margin-bottom: 0px;
        }
    </style>
@endsection

