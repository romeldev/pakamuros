@extends('emergencia::layouts.ticket')

@section('content')
    @include('emergencia::tickets.header')
    @php
        $footerNote = parametro(346);
    @endphp

    <p class="text-center"><strong>TIKET DE CITA EMERGENCIA</strong></p>
    <p class="info">FECHA: {{ $atencion->FechaHoraIngreso->format('d/m/Y H:i') }}</p>
    <p class="info">SERVICIO: {{ $atencion->servicioIngreso->Nombre }}</p>
    <p class="info">MEDICO: {{ $atencion->medicoIngreso->empleado->ApellidosNombres }}</p>
    <hr>

    <p class="info">HISTORIA: {{ $atencion->paciente->NroHistoriaClinica }}</p>
    <p class="info">PACIENTE: {{ $atencion->paciente->ApellidosNombres }}</p>
    <p class="info">CUENTA: {{ $atencion->IdCuentaAtencion }}</p>
    <p class="info">{{ $atencion->tipoFinanciamiento->Descripcion }}</p>
    <hr>

    <p>
        <span>
            Fecha: {{ now()->format('d/m/Y H:i') }}
        </span>
        <span style="margin-left: 20px">
            Usuario: {{ auth()->user()->Usuario }}
        </span>
    </p>
    <p class="text-center">{{ $footerNote }}</p>
@endsection
