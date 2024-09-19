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
        $atencion = $solicitudProcedimiento->Atencion;
        $paciente = $atencion->Paciente;
    @endphp

    <div>
        @include('consultaexterna::reports.atencion.encabezado')
    </div>
    <hr class="line">

    <div class="text-center text-bold" style="font-size: 22px;">SOLICITUD DE OTROS PROCEDIMIENTOS</div>
    <br>
    <div><b>Solicitud: {{ $solicitudProcedimiento->IdSolicitudProc }}</b></div>

    <div>Servicio: {{ $atencion->ServicioIngreso->Nombre }}</div>
    <div>F.Atencion: {{ $atencion->FechaHoraIngreso->format('d/m/Y H:i') }}</div>

    <div>Medico: {{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}</div>
    <div>Paciente: {{ $paciente->ApellidosNombres }}</div>
    <div>N° Historia: {{ $paciente->NumeroHistoria }}</div>
    <div>N° Archivo: {{ $paciente->NumeroArchivo }}</div>
    <div>N° Cuenta: {{ $atencion->IdCuenta }}</div>
    <div>Financiamiento: {{ $atencion->TipoFinanciamiento->Descripcion }}</div>
    <div>{{ $paciente->DocIdentidad->Descripcion }}: {{ $paciente->NroDocumento }}</div>
    <div>Edad: {{ $atencion->EdadText }}</div>

    <div>
        <b>Diagnosticos:</b> <br>
        <span>{{ $solicitudProcedimiento->Diagnostico->Codigo.' - '.$solicitudProcedimiento->Diagnostico->Descripcion }}</span>
    </div>
    <div>
        <b>Producto:</b> <br>
        <span>{{ "({$solicitudProcedimiento->Cantidad}) {$solicitudProcedimiento->Producto->Codigo} - {$solicitudProcedimiento->Producto->Nombre}" }}</span>
    </div>
    <div>
        <b>Observación:</b> <br>
        <span>{{ $solicitudProcedimiento->Observacion }}</span>
    </div>

    <br><br><br><br><br><br>

    <hr class="line">
    <div class="text-italic text-right">Fecha Impresión: {{ now()->format('d/m/Y h:i A') }}</div>
    <div class="text-center">
        <b>Conserve su TIKET-CENTRAL</b>
    </div>
</body>
</html>
