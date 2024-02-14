@extends('layouts.ticket.ticket')
@php
    $cita = $atencion->Cita;
    $cupo = str_pad($cita->Cupo, 2, '0', STR_PAD_LEFT);
    $usuarioCita = $atencion->Cuenta->UsuarioCrea;

@endphp
@section('tipoDoc')
    TICKET DE CITA
    @if ($cita->EsCitaAdicional===true)
        <div class="text-center text-bold" style="font-size: 18px;">(Adicional)</div>
    @endif 
    <div style="font-size:28px; padding-bottom:5px"> {{$cupo}}</div>
@endsection
@section('cuerpo')

    @if ($ordenPago)
        <span>N° Ord.Pago: {{$ordenPago->idOrdenPago}}</span>
    @endif
    <div>
        Fecha: {{ $cita->FechaInicio->format('d/m/Y') }}
        <span style="margin-left: 80px;">Hora: {{ $cita->FechaInicio->format('h:i A') }}</span>
    </div>
    <div>Consultorio: {{ ucwords(strtolower($atencion->ServicioIngreso->Nombre)) }}</div>
    <div>Médico: {{ ucwords(strtolower($atencion->MedicoIngreso->Empleado->ApellidosNombres)) }}</div>
    <hr class="line">
    <div>Paciente: {{ ucwords(strtolower($atencion->Paciente->ApellidosNombres)) }}</div>
    <div>Edad: {{ $atencion->Edad }}</div>
    <div>N° Historia Clínica: {{ $atencion->Paciente->NumeroHistoria }}</div>
    <div>N° Cuenta: {{ $atencion->IdCuenta }}</div>
    <div class="text-bold" >N° Archivo: {{ $atencion->Paciente->NumeroArchivo }}</div>
    <div>Tipo Financiamiento: {{ $atencion->TipoFinanciamiento->Descripcion }}</div>

@endsection
@section('auditoria')

    <div>Creado Por: {{ $usuarioCita->Nombres }} {{ $usuarioCita->ApellidoPaterno }}</div>
    <div style="margin-left: 90px">{{ now()->format('d/m/Y h:i A') }}</div>
    <div>Impreso Por: {{ ucwords(strtolower($usuarioImprime)) }}</div>
    <div style="margin-left: 95px">{{ now()->format('d/m/Y h:i A') }}</div>

@endsection
@section('mensaje')

    @if ($atencion->ServicioIngreso->Triaje===true)
        <div class="text-center text-bold" style="margin: 20px 0;">{{$mensajeTriaje}}</div>
    @endif

@endsection