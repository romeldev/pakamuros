@php
use Modules\Common\Models\Empleado;
    $userId = Auth::user()->IdEmpleado;
    $usuarioImprime = $userId ? Empleado::find($userId): null;
    $usuarioImprime = $usuarioImprime? $usuarioImprime->Nombres.' '.$usuarioImprime->ApellidoPaterno: 'Desconocido';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ticket</title>
    <link rel="stylesheet" href="{{ asset('/css/ticket.css') }}">
</head>
<body>
    @include('consultaexterna::reports.atencion.encabezado')
    <hr class="line">
    <div class="text-center text-bold" style="font-size: 22px;">
        @yield('documento')
        <div>@yield('puntoCarga')</div>
        <div style="font-size:18px;">@yield('adicional')</div>
        <div style="font-size:26px; padding-bottom:5px">@yield('cupo')</div>
    </div>
    <div><!-- cuerpo -->
        <div>
            Fecha: @yield('fecha')
            <span style="margin-left: 80px;">Hora: @yield('hora')</span>
        </div>
        <div>Consultorio: @yield('consultorio')</div>
        <div>Médico: @yield('medico')</div>
        <hr class="line">
        <div>Paciente: @yield('paciente')</div>
        <div>Edad: @yield('edad')</div>
        <div>N° Historia Clínica: @yield('historia')</div>
        <div>N° Cuenta: @yield('cuenta')</div>
        <div class="text-bold" >N° Archivo: @yield('archivo')</div>
        <div>Tipo Financiamiento: @yield('financiamiento')</div>
        @yield('otros')
    </div><!-- fin cuerpo -->
    <hr class="line">
    <div>
        <div>Creado Por: @yield('creadoPor')</div>
        <div style="margin-left: 90px">@yield('fechaCrea')</div>
        <div>Impreso Por: {{ ucwords(strtolower($usuarioImprime)) }}</div>
        <div style="margin-left: 95px">{{ now()->format('d/m/Y h:i A') }}</div>
        </div>
    <div class="text-center text-bold" style="margin: 20px 0;">
        @yield('mensaje')
    </div>

</body>
</html>