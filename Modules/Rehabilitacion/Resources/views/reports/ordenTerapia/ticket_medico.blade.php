
@extends('layouts.ticket')

@section('content')

    @include('reports.common.header_ticket', ['logo' => false])

    {{-- <style>
        .hr-medico {
            border: 1px solid black;
            margin-top: 100px;
            margin-bottom: 0px;
        }
    </style> --}}
    <table class="table" border="0">
        <tr>
            <td colspan="2" class="text-center">
                <h3 style="margin-top: 10px">HOJA DE TERAPIA - MÉDICO</h3>
                <br> <br>
            </td>
        </tr>
        <tr>
            <td width="80px" class="text-bold">FECHA:</td>
            <td>
                {{ $ordenTerapia->Fecha->format('d/m/Y H:i A') }}
            </td>
        </tr>
        <tr>
            <td class="text-bold">ORDEN:</td>
            <td>
                {{ $ordenTerapia->IdOrden }}
                <b style="margin-left: 20px;">CUENTA: </b> {{ $ordenTerapia->Atencion->IdCuenta }}
            </td>
        </tr>
        <tr>
            <td class="text-bold">PACIENTE:</td>
            <td>
                {{ $ordenTerapia->Atencion->Paciente->ApellidosNombres }} -
            </td>
        </tr>
        <tr>
            <td class="text-bold">EDAD:</td>
            <td>
                ({{ $ordenTerapia->Atencion->EdadText }}) -
                HC:{{ $ordenTerapia->Atencion->Paciente->NroHistoria }}
            </td>
        </tr>
        <tr>
            <td class="text-bold">DOCUMENTO:</td>
            <td>{{ $ordenTerapia->Atencion->Paciente->DocIdentidad->Descripcion }} - {{ $ordenTerapia->Atencion->Paciente->NroDocumento}}</td>
        </tr>
        <tr>
            <td class="text-bold">TERAPIA:</td>
            <td>{{ $ordenTerapia->Terapia->Descripcion }}</td>
        </tr>
        <tr>
            <td class="text-bold">N° SESIONES:</td>
            <td>{{ $ordenTerapia->Cantidad }}</td>
        </tr>
        <tr>
            <td class="text-bold">FRECUENCIA:</td>
            <td>{{ $ordenTerapia->Frecuencia }}</td>
        </tr>
        <tr>
            <td class="text-bold" colspan="2">PROCEDIMIENTOS:</td>
        </tr>
        <tr>
            <td colspan="2">
                <ul style="padding-left: 0px; list-style-type: none;">
                    @foreach ($ordenTerapia->Procedimientos as $procedimiento)
                    <li>{{ $procedimiento->Codigo.' - '.$procedimiento->Descripcion }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td class="text-bold" colspan="2">DIAGNÓSTICOS:</td>
        </tr>
        <tr>
            <td colspan="2">
                <ul style="padding-left: 0px; list-style-type: none;">
                    @foreach ($ordenTerapia->Atencion->AtencionDiagnosticos as $dx)
                    <li>{{ $dx->Diagnostico->CodigoNombre }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td class="text-bold" colspan="2">INDICACIONES:</td>
        </tr>
        <tr>
            <td colspan="2">{{ $ordenTerapia->Indicaciones }}</td>
        </tr>

        <tr style="heigth: 100px;">
            <td colspan="2" class="text-center" >
                <br><br><br><br><br>
                <div  class="card text-center">
                    {{ $ordenTerapia->Medico->Empleado->ApellidosNombres }} <br>
                    CMP: {{ $ordenTerapia->Medico->Colegiatura }}
                </div>
            </td>
        </tr>
    </table>

    <style>
        .card {
            width: 100px;
            background: none;
            margin: 0 auto;
            min-height: 100px !important;
        }
    </style>
@endsection
