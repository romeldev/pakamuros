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
        $atencion = $receta->Atencion;
        $paciente = $atencion->Paciente;

        $diagnosticos = $receta->Diagnosticos;

        // dd($diagnosticos->toArray());

        $formatCant = function($cant) {

            //formatear a dos digitos, llenar de ceros a la izquierda si es necesario
            return str_pad($cant, 2, '0', STR_PAD_LEFT);
        };

    @endphp

    <div>
        @include('consultaexterna::reports.atencion.encabezado')
    </div>
    <hr class="line">

    <div class="text-center text-bold" style="font-size: 22px;">SOLICITUD MÉDICA</div>
    <div class="text-center text-bold" style="font-size: 22px;">{{ strtoupper($receta->PuntoCarga->Descripcion) }}</div>
    <br>

    <div>Fecha: {{ $receta->FechaReceta? $receta->FechaReceta->format('d/m/Y h:i A'): null }}</div>
    <div>Consultorio: {{ $atencion->ServicioIngreso->Nombre }}</div>
    <div>Prof.Salud: {{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}</div>
    <hr class="line">

    <div><b>N° ORDEN: {{ $receta->idReceta }}</b></div>
    <div>N° Historia: {{ $atencion->Paciente->NumeroHistoria }}</div>
    <div>N° Archivo: {{ $atencion->Paciente->NumeroArchivo }}</div>
    <div>N° Cuenta: {{ $atencion->IdCuenta }}</div>
    <div>Paciente: {{ $atencion->Paciente->ApellidosNombres }}</div>
    <div>Financiamiento: {{ $atencion->TipoFinanciamiento->Descripcion }}</div>
    <div>Edad: {{ $atencion->EdadText }}</div>

    <div>
        <b>Diagnosticos:</b> <br>
        <div style="margin-left: 10px;">
            @foreach ($diagnosticos as $diagnostico)
                {{ $diagnostico->Codigo.' - '.$diagnostico->Descripcion }} <br>
            @endforeach
        </div>
    </div>

    <hr class="line">

    <div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>CPMS</th>
                    <th>DESCRIPCIÓN</th>
                    <th>CANT</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($receta->Detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->Item->Codigo }}</td>
                        <td>{{ $detalle->Item->Nombre }}</td>
                        <td class="text-right">{{ $formatCant($detalle->CantidadPedida) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <hr class="line">
    <div class="text-italic text-right">Fecha Impresión: {{ now()->format('d/m/Y h:i A') }}</div>

    <br> <br>
    <div class="text-center">
        <b>Conserve su TIKET-CENTRAL</b>
    </div>
</body>
</html>
