@php
    //$usuarioImprime = getUserAuth()->ApellidosNombres ?? 'Desconocido';
    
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
    @include('layouts.ticket.encabezado')
    <hr class="line">
    <div class="text-center text-bold" style="font-size: 22px;">
        @yield('documento')
        <div style="padding-bottom:5px">@yield('documentoSc')</div>
        <div>@yield('puntoCarga')</div>
        <div style="font-size:18px;">@yield('adicional')</div>
        <div style="font-size:26px; padding-bottom:5px">@yield('cupo')</div>

    </div>
    <div style="font-size: 17px"><!-- cuerpo -->
        @yield('top')
        <div style="font-size: 19px">
            <strong>
            Fecha: @yield('fecha')
            <span style="margin-left: 32px;">Hora: @yield('hora')</span>
            </strong>
        </div>
        <div>@yield('ordenPago')</div>
        <div>Consultorio: @yield('consultorio')</div>
        <div>Médico: @yield('medico')</div>
        <hr class="line">
        <div class="text-bold" style="font-size: 19px">N° Archivo: @yield('archivo')</div>
        <div>Paciente: @yield('paciente')</div>
        <div>Edad: @yield('edad')</div>
        <div>N° Historia Clínica: @yield('historia')</div>
        <div>N° Cuenta: @yield('cuenta')</div>
        <div>Tipo Financiamiento: @yield('financiamiento')</div>
        @yield('bottom')
    </div><!-- fin cuerpo -->
    <hr class="line">
    <div style="font-size: 14px">
        <div>@yield('creadoPor')</div>
        <div style="margin-left: 79px">@yield('fechaCrea')</div>
<<<<<<< HEAD
        <div>Impreso Por: {{ ucwords(mb_convert_case($usuarioImprime,MB_CASE_LOWER, "UTF-8")) }}</div>
        <div style="margin-left: 83px">{{ now()->format('d/m/Y h:i A') }}</div>
=======
        <!--div>Impreso Por: {{ ucwords(mb_convert_case($usuarioImprime,MB_CASE_LOWER, "UTF-8")) }}</div-->
        <div>Fecha Impresión: {{ now()->format('d/m/Y h:i A') }}</div>
>>>>>>> 58d6679ae05a065542ff563b695f187f64df2237
    </div>
    <div class="text-center text-bold" style="margin: 20px 0;">
        @yield('mensaje')
    </div>

</body>
</html>