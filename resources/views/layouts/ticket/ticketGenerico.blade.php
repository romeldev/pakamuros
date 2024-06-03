<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ticket</title>
    <link rel="stylesheet" href="{{ asset('/css/ticket.css') }}">
    <style>
        .style-detalles {
            font-size: 16px;
<<<<<<< HEAD
        }
        .name{
            font-size: 14px;
=======
>>>>>>> 1b39c192cb93a90ea4b45b5454efcc89d88283d5
        }
        th {
            font-size: .62rem;
        }
    </style>
    @yield('css')
</head>
<body>
    @include('layouts.ticket.encabezado')
    <hr class="line">
    <div class="text-center text-bold" style="font-size: 22px;">
        @yield('documento')
        <div>@yield('infoDocumento')</div>
        <div style="font-size:26px; padding-bottom:5px">@yield('cupo')</div>
    </div>
    <div style="font-size: 17px"><!-- cuerpo -->
        @yield('cuerpo')
    </div><!-- fin cuerpo -->

    <div style="font-size: 13px; margin-top:10px">
        <div>@yield('creadoPor')</div>
        <div style="margin-left: 75px">@yield('fechaCrea')</div>
        <div>@yield('impresoPor')</div>
        <div style="margin-left: 78px">@yield('fechaImpreso')</div>
        <div>@yield('infoImpresion')</div>
    </div>
    <div class="text-center text-bold" style="margin: 20px 0;">
        @yield('mensaje')
    </div>

</body>
@yield('js')
</html>