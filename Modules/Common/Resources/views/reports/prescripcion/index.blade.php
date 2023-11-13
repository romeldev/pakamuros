<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Receta</title>
    <style>
        .container{
            display: flex;
        }

        .receta{
            flex: 70%;
            background: rgb(199, 199, 229);
            padding: 10px;
        }

        .indicaciones {
            flex: 30%;
            background: rgb(234, 196, 196);
            padding: 10px;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: bold;
        }

        .text-italic {
            font-style: italic;
        }

        .ul-diagnosticos {
            list-style: none;
            padding: 0;
            font-style: italic;
        }

        .line {
            border-bottom: 1px solid black;
            display: block;
        }
        
    </style>
</head>
<body>
    @php
        $receta->load([
            'Detalles.Diagnostico',
            'Detalles.Item',
        ]);

        $paciente = $receta->paciente;

        $atencion = $receta->Atencion;

        $codigoAsegurado = $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado;

        $servicio = null;

        if($atencion->IdTipoServicio == 1){ // consulta externa
            $servicio = $receta->Servicio;
        }

        if($atencion->IdTipoServicio == 2){ // emergencia
            $servicio = $receta->Evolucion->Servicio;
        }

        $diagnosticos = $receta->Detalles->pluck('Diagnostico')->unique('Codigo')->values();
    @endphp

    {{-- <div class="container">
        <div class="receta">
            @include('common::reports.prescripcion.medicamentos')
        </div>
        <div class="indicaciones">
            @include('common::reports.prescripcion.indicaciones')
        </div>
    </div> --}}


    <div>
        <div style="width: 70%; background: red; display: inline-block; vertical-align: top;">
            @include('common::reports.prescripcion.medicamentos')
        </div>
        <div style="width: 28%; background: blue; display: inline-block; vertical-align: top;">
            @include('common::reports.prescripcion.indicaciones')
        </div>
    </div>


</body>
</html>