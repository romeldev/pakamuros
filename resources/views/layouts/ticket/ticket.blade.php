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
        @yield('tipoDoc')
    </div>
    <div>
        @yield('cuerpo')
    </div>
    <hr class="line">
    <div>
        @yield('auditoria')
    </div>
    <div>
        @yield('mensaje')
    </div>

</body>
</html>