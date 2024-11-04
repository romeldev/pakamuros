<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Receta</title>

    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}
    <style>
        .firma {
            min-width: 220px;
            /* background: red; */
            display: inline-block;
            border-top: 1px solid black;
            margin-top: 100px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .apoderado {
            border-bottom: 1px solid rgb(156, 156, 156);
            height: 40px;
        }
    </style>
</head>
<body>
    @php
        $atencion = $receta->Atencion;
        $paciente = $atencion->Paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;

        $servicio = $atencion->IdTipoServicio==1? $atencion->ServicioIngreso: $receta->Evolucion->Servicio;

        $diagnosticos = $receta->Detalles->pluck('Diagnostico')->unique('Codigo')->values();


        // dd($receta->toArray());
    @endphp

    {{-- TITULO --}}
    <div class="text-center" style="font-size: 18px">
        <table width=100% border="0">
            <tr class="text-bold">
                <td width="200px"></td>
                <td>RECETA ÚNICA ESTANDARIZADA</td>
                <td width="200px" class="text-right">N° {{ $receta->idReceta }}</td>
            </tr>
        </table>
    </div>

    <br>
    {{-- GENERAL --}}
    <div>
        <table width="100%">
            <tr>
                <td width="50%">
                    <table class="table">
                        <tr>
                            <td class="text-bold" width="100px;">PACIENTE:</td>
                            <td>{{ $paciente->ApellidosNombres }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">NACIMIENTO:</td>
                            <td>{{ $paciente->FechaNacimiento? $paciente->FechaNacimiento->format('d/m/Y'): '' }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">N° HISTORIA:</td>
                            <td>{{ $paciente->NumeroHistoria }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">N° ARCHIVO:</td>
                            <td>{{ $paciente->NumeroArchivo }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">CUENTA:</td>
                            <td>{{ $atencion->IdCuenta }}</td>
                        </tr>
                    </table>
                </td>
                <td width="50%">
                    <table class="table">
                        <tr>
                            <td class="text-bold" width="100px;">FINANCIAMIENTO:</td>
                            <td>{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">ATENCION:</td>
                            <td>{{ $servicio->TipoServicio->Descripcion }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">CONSULTORIO:</td>
                            <td>{{ $servicio->Nombre }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">FILIACIÓN:</td>
                            <td>{{ $paciente->NumeroArchivo }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">N° FUA:</td>
                            <td>{{ $filiacion->CodigoAsegurado }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <br>
    {{-- MEDICAMENTOS --}}
    <div>
        <table class="table table-border">
            <tr class="text-center text-bold">
                <td>N°</td>
                <td>DX</td>
                <td>CÓDIGO</td>
                <td>DESCRIPCIÓN</td>
                <td>CONCENTRACIÓN</td>
                <td>FF</td>
                <td>CANT</td>
            </tr>

            @foreach ($receta->Detalles as $key => $detalle)
                <tr class="text-center">
                    <td>{{ $key+1 }}</td>
                    <td>{{$detalle->Diagnostico->Codigo }}</td>
                    <td>{{ $detalle->Item->Codigo }}</td>
                    <td class="text-left">{{ $detalle->Item->Denominacion }}</td>
                    <td>{{ $detalle->Item->Concentracion }}</td>
                    <td>{{ $detalle->Item->FormaFarmaceutica }}</td>
                    <td>{{ $detalle->CantidadPedida }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    <br>
    {{-- DIAGNÓSTICOS --}}
    <div>
        <div class="text-bold">DIAGNÓSTICOS:</div>
        <ul class="list">
            @foreach ($diagnosticos as $key => $dx)
                <li>{{ $dx->Codigo }}: {{$dx->Descripcion}}</li>
            @endforeach
        </ul>
    </div>

    <br>
    {{-- APODERADO --}}
    <div>
        <div class="text-bold">Datos del acompañante o personal de salud:</div>
        <div class="apoderado"></div>
    </div>

    <br>
    {{-- FIRMAS --}}
    <div>
        <table class="table">
            <tr class="text-center">
                <td width="34%">
                    <span class="firma">
                        MEDICO RESPONSABLE
                    </span>
                </td>
                <td width="32%">
                    <span class="firma">
                        RESPONSABLE DE FARMACIA
                    </span>
                </td>
                <td width="34%">
                    <span class="firma">
                        PADRE O APODERADO
                    </span>
                </td>
            </tr>
            <tr>
                <td width="34%">Fecha de atención {{ $receta->FechaReceta->format('d/m/Y') }}</td>
                <td width="32%"></td>
                <td width="34%" class="text-right">Valida hasta: {{ $receta->fechaVigencia->format('d/m/Y') }}</td>
            </tr>
        </table>
    </div>




</body>
</html>
