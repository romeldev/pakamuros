<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Receta - Indicaciones</title>
    {{-- <link rel="stylesheet" href="{{ asset('/css/ticket.css') }}"> --}}
    {!! cssInLine('/css/ticket.css') !!}


    <style>

        body {
            /* padding: 0;
            margin: 0; */

            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;

            color: #2B547D;
        }
        .container {
            border: 2px solid #DDDDDD;
            max-width: 80mm;

            border-radius: 5px;
            padding: 5px;
        }

        .title-indicaciones {
            background: #2B547D;
            color: #FFFFFF;
            font-weight: bold;
            padding: 5px;
        }

        .title-nro-receta {
            background: #CE925E;
            color: #FFFFFF;
            font-weight: bold;
            padding: 5px;
        }

        .prescriptor {
            border-top: 1px solid #2B547D;
            padding-top: 5px;
            text-align: center;

            margin: 0 20px;
        }

    </style>
</head>
<body>
    @php
        $atencion = $receta->Atencion;
        $paciente = $atencion->Paciente;
        $diagnosticos = $receta->Diagnosticos;


    @endphp

    <div class="container">
        <div>
            @include('consultaexterna::reports.atencion.encabezado')
        </div>
        <hr class="line">

        <div class="text text-center text-bold">
            RECETA UNICA ESTANDARIZADA
        </div>
        <br>
        <div>
            <table width="100%">
                <tr>
                    <td>
                        <span class="title-indicaciones">INDICACIONES</span>
                    </td>
                    <td class="text-right">
                        <span class="title-nro-receta">N° {{ $receta->idReceta }}</span>
                    </td>
                </tr>
            </table>
        </div>

        <br>

        <div><b>PACIENTE:</b> {{ $atencion->Paciente->ApellidosNombres }}</div>


        <ol style="padding-left: 14px;">
            @foreach ($receta->Detalles->where('Item.TipoProducto', 0) as $key => $detalle)
                <li>{{ $detalle->Indicacion }}</li>
            @endforeach
        </ol>

        <br> <br> <br>
        <div class="prescriptor">
            {{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}
        </div>


        <br>
        <div class="text-center">
            <table width="100%">
                <tr>
                    <td>
                        @if ($receta->FechaReceta)
                            F.Indicada: {{ $receta->FechaReceta->format('d/m/Y') }}
                        @endif
                    </td>
                    <td>
                        @if ($receta->fechaVigencia)
                            F.Vigencia: {{ $receta->fechaVigencia->format('d/m/Y') }}
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

</body>
</html>
