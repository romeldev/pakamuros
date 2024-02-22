@extends('emergencia::layouts.simple-ticket')

@section('content')

<style>
    @page { margin: 20px; }
    body { margin: 10px; }

    body {
        font-size: 12px !important;
    }

</style>

@php
    $atencion = $interconsulta->atencion;
    $paciente = $atencion->paciente;
@endphp

@include('common::reports.interconsulta.header')

<table width="100%" border="0">
    <tr>
        <th colspan="2">TICKET DE INTERCONSULTA</th>
    </tr>
    <tr>
        <td width="110px">Servicio</td>
        <td>Interconsulta</td>
    </tr>
    <tr>
        <td>Fecha Atencion</td>
        <td>{{ $atencion->FechaHoraIngreso->format('d/m/Y H:m') }}</td>
    </tr>
    <tr>
        <td>N° Cuenta</td>
        <td>{{ $atencion->IdCuenta }}</td>
    </tr>
    <tr>
        <td>Paciente</td>
        <td>{{ $paciente->ApellidosNombres }}</td>
    </tr>
    <tr>
        <td>Documento</td>
        <td>{{ $paciente->DocIdentidad->Descripcion.' - '.$paciente->NroDocumento }}</td>
    </tr>
    <tr>
        <td>Edad</td>
        <td>{{ $paciente->EdadText }}</td>
    </tr>
    <tr>
        <td>Consultorio</td>
        <td>{{ $atencion->ServicioIngreso->Nombre }}</td>
    </tr>
    <tr>
        <td>Prof. Salud</td>
        <td>{{ $interconsulta->MedicoSolicitante->Empleado->ApellidosNombres }}</td>
    </tr>
    <tr>
        <td>Tipo Plan</td>
        <td>{{ $atencion->TipoFinanciamiento->Descripcion }}</td>
    </tr>
    <tr>
        <td>Especialidad</td>
        <td>{{ $interconsulta->EspecialidadSolicitada->Nombre }}</td>
    </tr>
    <tr>
        <td>Diagnostico</td>
        <td>
            <ul style="margin: 0; padding-left: 20px">
                @foreach ($interconsulta->interconsultaDiagnosticos as $item)
                    <li>{{ $item->Diagnostico->CodigoNombre }}</li>
                @endforeach
            </ul>

        </td>
    </tr>

    <tr>
        <td colspan="2" class="text-resumen">
            <b>Resumen: </b> <br>
            <span>{{ $interconsulta->Resumen }}</span>
        </td>
    </tr>

    <tfoot>
        <tr>
            <td colspan="2" class="text-center">
                <div style="background: none; display:block; height: 80px;">
                    {{-- firma y sello --}}
                </div>
                <hr>
                Fecha: {{ now()->format('d/m/Y H:m A') }}  <br>
                <b>Conserve su TICKET-CENTRAL</b>
            </td>
        </tr>
    </tfoot>
</table>
@endsection


<style>
    .text-resumen {
        /* jutificar texto */
        text-align: justify;
    }
</style>