@extends('layouts.ticket')

@section('content')

    @php
        $atencion = $solicitudProcedimiento->Atencion;
        $paciente = $atencion->Paciente;
    @endphp

    @include('emergencia::tickets.header')

    <hr>

    <table class="table">
        <tr>
            <td> <b>Servicio:</b> {{ $atencion->ServicioIngreso->Nombre }}</td>
        </tr>
        <tr>
            <td> <b>F.Atencion:</b> {{ $atencion->FechaHoraIngreso->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>
                <span style="margin-right: 20px;"> <b>Solicitud:</b> {{ $solicitudProcedimiento->IdSolicitudProc }}</span>
                <span style="margin-right: 20px;"> <b>Cta:</b> {{ $atencion->IdCuenta }}</span>
                <span> <b>H:</b> {{ $paciente->NroHistoria }}</span>
            </td>
        </tr>
        <tr>
            <td> <b>Médico:</b> {{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}</td>
        </tr>
        <tr>
            <td> <b>Paciente:</b> {{ $paciente->ApellidosNombres }}</td>
        </tr>
        <tr>
            <td>
                <span style="margin-right: 20px;"> <b>{{ $paciente->DocIdentidad->Descripcion }}:</b> {{ $paciente->NroDocumento }}</span>
                <span> <b>Edad:</b> {{ $atencion->EdadText }}</span>
            </td>
        </tr>
        <tr>
            <td> <b>Financiamiento:</b> {{ $atencion->TipoFinanciamiento->Descripcion }} </td>
        </tr>
        <tr>
            <td> <b>Diagnóstico: </b> <br> {{ $solicitudProcedimiento->Diagnostico->Codigo.' - '.$solicitudProcedimiento->Diagnostico->Descripcion }}</td>
        </tr>
        <tr>
            <td> <b>Producto:</b> <br> {{ "({$solicitudProcedimiento->Cantidad}) {$solicitudProcedimiento->Producto->Codigo} - {$solicitudProcedimiento->Producto->Nombre}" }}</td>
        </tr>
        <tr>
            <td> <b>Observacion:</b> <br> {{ $solicitudProcedimiento->Observacion }}</td>
        </tr>
        <tr>
            <td class="text-center"> 
                <div class="firma-container"></div>
                <span class="firma">
                    {{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}
                </span>
            </td>
        </tr>

    </table>


    <style>

        .firma-container {
            height: 100px;
            background: none;
            width: 100%;
        }

        
        .firma {
            border-top: 2px solid  #000;
            width: 100%;
        }

    </style>
@endsection
