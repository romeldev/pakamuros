@php
    //$usuarioImprime = getUserAuth()->ApellidosNombres ?? 'Desconocido';
@endphp
<!DOCTYPE html>
<html lang="en">
<body>
    <div class="text-center text-bold" style="font-size: 22px;">
        @yield('documento')
        <div style="padding-bottom:5px">@yield('documentoSc')</div>
        <div>@yield('puntoCarga')</div>
        <div style="font-size:18px;">@yield('adicional')</div>
        <div style="font-size:26px; padding-bottom:5px">@yield('cupo')</div>
    </div>
    {{-- <div style="font-size: 17px"><!-- cuerpo -->
        @yield('top')
        <div style="font-size: 19px">
            <strong>
                Fecha: @yield('fecha')
                <span style="margin-left: 32px;">Hora: @yield('hora')</span>
            </strong>
        </div>
        <div>@yield('ordenPago')</div>
        <div>Consultorio: @yield('consultorio')</div>
        <div>Prof. Salud: @yield('medico')</div>
        <hr class="line">
        <div class="text-bold" style="font-size: 19px">N° Archivo: @yield('archivo')</div>
        <div>Paciente: @yield('paciente')</div>
        <div>Edad: @yield('edad')</div>
        <div>N° Historia: @yield('historia')</div>
        <div>N° Cuenta: @yield('cuenta')</div>
        <div>Financiamiento: @yield('financiamiento')</div>
        @yield('bottom')
    </div>
    <hr class="line">
    <div style="font-size: 14px">
        <div>@yield('creadoPor')</div>
        <div style="margin-left: 79px">@yield('fechaCrea')</div>
        <div>Impreso Por: {{ ucwords(mb_convert_case($usuarioImprime, MB_CASE_LOWER, 'UTF-8')) }}</div>
        <div style="margin-left: 83px">{{ now()->format('d/m/Y h:i A') }}</div>
    </div>
    <div class="text-center text-bold" style="margin: 20px 0;">
        @yield('mensaje')
    </div> --}}

</body>

</html>
