<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ticket</title>
    {{-- <link rel="stylesheet" href="{{ asset('/css/ticket.css') }}"> --}}
    {!! cssInLine('/css/ticket.css') !!}
</head>
<body>
    @php
        $cita = $atencion->Cita;
        $cupo = str_pad($cita->Cupo, 2, '0', STR_PAD_LEFT);

        $usuarioCita = $atencion->Cuenta->UsuarioCrea;
    @endphp

    <div>
        @include('consultaexterna::reports.atencion.encabezado')
    </div>
    <hr class="line">

    <div class="text-center text-bold" style="font-size: 22px;">TICKET DE CITA</div>
    @if ($cita->EsCitaAdicional===true)
    <div class="text-center text-bold" style="font-size: 18px;">(Adicional)</div>
    <br>
    @endif
    <div class="text-bold" style="font-size: 20px;">
        Cupo: {{ $cupo }}

        @if ($ordenPago)
            <span style="margin-left: 20px;">N° Ord.Pago: {{$ordenPago->idOrdenPago}}</span>
        @endif
    </div>
    <div class="text-bold" style="font-size: 22px;">Fecha: {{ $cita->FechaInicio->format('d/m/Y h:i A') }}</div>
    <div>Consultorio: {{ $atencion->ServicioIngreso->Nombre }}</div>
    <div>Médico: {{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}</div>
    <hr class="line">

    <div>N° Historia: {{ $atencion->Paciente->NumeroHistoria }}</div>
    <div class="text-bold" >N° Archivo: {{ $atencion->Paciente->NumeroArchivo }}</div>
    <div>N° Cuenta: {{ $atencion->IdCuenta }}</div>
    @if ($ordenPago)
        <div>N° Orden Pago: {{ $ordenPago->idOrdenPago }}</div>
    @endif
    <div>Paciente: {{ $atencion->Paciente->ApellidosNombres }}</div>
    <div>Plan: {{ $atencion->TipoFinanciamiento->Descripcion }}</div>
    <div>Interconsulta: SI( ) <span style="margin-left: 100px;">NO ( )</span></div>

    <hr class="line">

    <div>Usuario Cita: {{ $usuarioCita->Usuario }}</div>
    <div>Usuario Impresión: {{ $usuarioImprime }}</div>

    @if ($atencion->ServicioIngreso->Triaje===true)
        <div class="text-center text-bold" style="margin: 20px 0;">{{$mensajeTriaje}}</div>
    @endif
    <div class="text-italic">Fecha Impresión: {{ now()->format('d/m/Y h:i A') }}</div>
</body>
</html>
