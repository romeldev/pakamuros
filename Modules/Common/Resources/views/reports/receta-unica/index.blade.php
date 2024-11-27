<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Receta</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            table-layout: fixed;
        }
    
        thead {
            display: table-header-group; /* Asegura que el encabezado se repita */
        }
    
        tfoot {
            display: table-footer-group; /* Asegura que el pie de tabla se mantenga */
        }
    
        tbody {
            display: table-row-group;
        }
    
        tr, td {
            page-break-inside: avoid; /* Evita que las filas se dividan */
        }

        .text-start { text-align: left;}
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        .line { border-bottom: 1px solid black; margin: 4px 0; }
    </style>
</head>
<body>

    @php
        $atencionDiagnosticos = $receta->Atencion->AtencionDiagnosticos;
        $diagnosticos = $receta->Detalles->map(function($detalle) use ($atencionDiagnosticos) {
            $atencionDiagnostico = $atencionDiagnosticos->where('IdDiagnostico', $detalle->idDiagnostico)->first();
            return [
                'Codigo' => $detalle->Diagnostico->Codigo,
                'Nombre' => trim($detalle->Diagnostico->Descripcion),
                'Tipo' => $atencionDiagnostico? $atencionDiagnostico->SubClasificacionDx->Descripcion: '',
            ];
        })->unique()->values()->toArray();
    @endphp

    {{-- NOMBRE, EDAD --}}
    <div class="clearfix">
        <div style="width: 75%; float: left;">
            Nombres y Apellidos: {{ $receta->Atencion->Paciente->ApellidosNombres }}
        </div>
        <div style="width: 25%; float: left;" class="text-end">
            Edad: {{ $receta->Atencion->EdadText }}
        </div>
    </div>

    {{-- SIS, HISTORIA --}}
    <div class="clearfix">
        <div style="width: 75%; float: left;">
            Código de atención del SIS: {{ $receta->Atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado }}
        </div>
        <div style="width: 25%; float: left;" class="text-end">
            HC: {{ $receta->Atencion->Paciente->NumeroHistoria }}
        </div>
    </div>
    <br>


    <div class="clearfix">
        <div style="width: 30%; float: left;">
            <b>USUARIO</b>
            <br>
            <label>{{ $receta->Atencion->FuenteFinanciamiento->Descripcion }}</label>
        </div>
        <div style="width: 35%; float: left;">
            <b>ATENCIÓN</b>
            <br>
            <label>{{ $receta->Atencion->TipoServicio->Descripcion }}</label>
        </div>
        <div style="width: 35%; float: left;">
            <b>ESPECIALIDAD MÉDICA</b>
            <br>
            <label>{{ $receta->Servicio->Especialidad->Nombre }}</label>
        </div>
    </div>
    <br>

    {{-- diagnosticos --}}
    <div>
        <b>Diagnóstico (Definitivo/Presuntivo)</b>
        <ul style="margin: 0">

            @foreach ($diagnosticos as $dx)
            <li>
                {{ $dx['Codigo'] }} - {{ $dx['Nombre'] }} <i>({{ $dx['Tipo'] }})</i>
            </li>
            @endforeach
        </ul>
    </div>
    <br>

    {{-- medicamentos --}}
    <div class="line"></div>
    <div>
        <b>Rp.</b>
    </div>

    <table width="100%" border="0">
        <thead>
            <tr class="text-bold" style="border-bottom: 1px solid black;">
                <td align="left" width="60px">CIE-10</td>
                <td align="center">Medicamento o Insumo <br> (Obligatorio DCI)</td>
                <td align="center" width="140px">Concentración</td>
                <td align="center" width="100px">Forma Farmaceutica</td>
                <td align="right" width="80px">Cantidad</td>
            </tr>
        </thead>

        <tbody>
            {{-- @for ($i = 0; $i < 10; $i++) --}}
                @foreach ($receta->Detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->Diagnostico->Codigo }}</td>
                        <td>{{ $detalle->Item->Codigo.' - '.$detalle->Item->Denominacion }}</td>
                        <td>{{ $detalle->Item->Concentracion }}</td>
                        <td>{{ $detalle->Item->FormaFarmaceutica }}</td>
                        <td align="right">{{ fill($detalle->CantidadPedida, '0', 2) }}</td>
                    </tr>
                @endforeach
            {{-- @endfor --}}
        </tbody>
    </table>
</body>
</html>