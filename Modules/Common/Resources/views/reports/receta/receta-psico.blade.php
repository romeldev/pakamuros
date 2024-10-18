<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>RECETA ESPECIAL PARA ESTUPEFACIENTES Y PSICOTROPICOS</title>

    {{-- importar hce.css --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/oficio.css') }}"> --}}
    {!! cssInLine('css/oficio.css') !!}
    <style>
        .card-title {
            display: inline-block;
            border: 2px solid black;
            padding: 5px 20px;
        }

        .card-firma {
            display: inline-block;
            padding: 5px 20px;
            font-weight: bold;
            border-top: 1px dotted black;
        }
    </style>
</head>
<body>
    @php
        $receta = $detalle->Receta;
        $atencion = $receta->Atencion;
        $paciente = $atencion->Paciente;
        $medicamento = $detalle->Item;



    @endphp

    <div class="text-center">
        <div class="text-center text-bold card-title">
            RECETA ESPECIAL PARA <br>
            ESTUPEFACIENTES Y PSICOTROPICOS <br>
            (D.L 22095 / DS-023-01-SA)
        </div>
    </div>
    <br>


    <div class="line"></div>

    <div>
        <p><b>PACIENTE:</b> {{ $paciente->ApellidosNombres }}</p>
        <p><b>DIAGNÓSTICO:</b> {{ $detalle->Diagnostico->Codigo.' - '.$detalle->Diagnostico->Descripcion }}</p>
        <p><b>DOMICILIO:</b> {{ $paciente->DireccionDomicilio }}</p>
        <p>
            <b>DOCUMENTO:</b> {{ $paciente->NroDocumento }} ({{ $paciente->DocIdentidad->Descripcion }})

            <b style="margin-left: 20px">TELÉFONO:</b> {{ $paciente->Telefono }}
        </p>
    </div>

    <div class="line"></div>

    <div>
        <p><b>RP:</b></p>
        <p>
            <b>NOMBRE DEL MEDICAMENTO:</b> {{ $medicamento->Nombre }}
        </p>
        <p>
            <b>DCI:</b> {{ $medicamento->Nombre }}
        </p>
        <p>
            <b>CONCENTRACIÓN:</b> {{ $medicamento->Concentracion }}
        </p>
        <p>
            <b>FORMA FARMACÉUTICA:</b> {{ $medicamento->FormaFarmaceutica }}
            <b style="margin-left: 20px">CANTIDAD:</b> {{ $detalle->CantidadPedida }}
        </p>
        <p>
            <b>POSOLOGÍA:</b> {{ "{$detalle->DosisUnitaria} {$detalle->UnidadMedida} {$detalle->Frecuencia}" }}
        </p>
        <p>
            <b>DURANTE:</b> {{ $detalle->DuracionTratamiento}}
        </p>
    </div>

    <div class="line"></div>

    <div>
        <p><b>PROFESIONAL MÉDICO:</b></p>
        <p>
            <b>NOMBRE Y APELLIDOS:</b> {{ $receta->Medico->Empleado->ApellidosNombres }}
        </p>
        <p>
            <b>DIRECCIÓN:</b> <span>...............................................</span>
            <b>DISTRITO:</b>  <span>......................................</span>
        </p>
        <p>
            <b>PROVINCIA:</b> <span>...............................................</span>
            <b>N° DE COLEGIATURA:</b> {{ $receta->Medico->Colegiatura }}
        </p>
        <p>
            <b>TELEFONO:</b> <span>.....................</span>
            <b>LUGAR Y FECHA DE EXPEDICIÓN:</b> {{ $estab->Distrito->Descripcion }}, {{ $receta->FechaReceta->format('d/m/Y') }}
        </p>
    </div>

    <table border="0" width="100%">
        <tr>
            <td width="50%" class="text-center" height="120" style="vertical-align: bottom">
                <div class="card-firma">
                    FIRMA Y SELLO DEL MÉDICO
                </div>
            </td>
            <td width="50%" class="text-center" height="120" style="vertical-align: bottom">
                <div class="text-bold" style="font-size: 16px">CONTROL Y FISCALIZACIÓN</div>
            </td>
        </tr>
    </table>
</body>
</html>
