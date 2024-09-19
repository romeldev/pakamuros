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
    <div>
        @include('consultaexterna::reports.atencion.encabezado')
    </div>
    <hr class="line">

    <div class="text-center text-bold" style="font-size: 22px;">IMPRESIÓN DE PRUEBA</div>

    <hr class="line">

    <div>
        ESTA IMPRESIÓN ES DE PRUEBA, NO TIENE VALIDEZ LEGAL
    </div>
    <hr class="line">
    <div class="text-italic text-center">Fecha Impresión: {{ now()->format('d/m/Y h:i A') }}</div>
    <div class="text-center text-italic">{{ $user->FullName ?? '' }}</div>

    <br> <br>
</body>
</html>
