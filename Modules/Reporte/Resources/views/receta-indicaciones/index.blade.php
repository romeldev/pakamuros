<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Indicaciones</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }

        .firma {
            display: inline-block;
            padding: 5px;
            border-top: 2px solid #000;
            padding: 5px 10px;
        }
        
    </style>
</head>
<body>

    @php
        // dd($receta->toArray());

        $establecimiento = App\SIGH\Models\Maestra\Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();
        $logoHospital = logoHospital('base64');
        $logoMinsa = imgInline('build/img/logo-minsa-black.png');

    @endphp

    <div class="text-center">
        <img src="{{$logoMinsa}}" alt="Logo minsa" height="100">
    </div>
    
    <br>
    <div class="text-center text-bold">
        <div>{{$establecimiento->Nombre }}</div>
    </div>

    <br>
    <div class="text-center text-bold">
        <div>RECETA ÚNICA ESTANDARIZADA</div>
        <div>INDICACIONES</div>
        <div style="color: rgb(206, 71, 71); font-size: 22px">N° {{ $receta->idReceta }}</div>
    </div>


    <br>
    <div>
        Nombre y apellidos: {{ $receta->Atencion->Paciente->ApellidosNombres }}
    </div>

    <br>
    <div>Medicamentos: </div>
    <ol style="margin: 0; padding-left: 20px;">
        @foreach ($receta->Detalles->where('Item.TipoProducto', 0) as $key => $detalle)
            <li style="margin-top: 4px;">{{ $detalle->Indicacion2 }}</li>
        @endforeach
    </ol>

    <div class="text-center">
        <br><br><br><br><br>
        <div class="firma">
            <span>{{ $receta->Medico->Empleado->ApellidosNombres }}</span>
            @if ($receta->Medico->Colegiatura)
                <br>
                <span>Colegiatura:  {{ $receta->Medico->Colegiatura }}</span>
            @endif
        </div>
    </div>

    <br>
    <div class="text-center">
        <table width="100%">
            <tr>
                <td>
                    @if ($receta->FechaReceta)
                        {{ $receta->FechaReceta->format('d/m/Y') }}
                        <span style="display:inline-block; border-top: 2px solid #000">
                            Fecha de atención
                        </span>
                    @endif
                </td>
                <td>
                    @if ($receta->fechaVigencia)
                        {{ $receta->fechaVigencia->format('d/m/Y') }}
                        <span style="display:inline-block; border-top: 2px solid #000">
                            Válido hasta
                        </span>
                    @endif
                </td>
            </tr>
        </table>
    </div>
    
</body>
</html>