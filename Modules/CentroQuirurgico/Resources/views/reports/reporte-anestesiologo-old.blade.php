<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            border-collapse: collapse;
        }

        table, th, td {
            /* border: 1px solid black; */
        }

        th, td {
            padding: 5px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .custom-ul {
            /* list-style-type: none; */
            margin: 0px;
            padding-left: 20px;
        }

        .text-center {
            text-align: center;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            border-bottom: 2px solid black;
        }

        .card {
            padding: 5px;
            border-radius: 0px;
        }

        .card.orange {
            background-color: #FFCB04;
        }

        .card.grey {
            background-color: #ececec;
        }

        .card.grey-bold {
            background-color: #d4d4d4;
        }

        .text-bold {
            font-weight: bold;
        }

    </style>


    @php
        $solicitudSop = $reporte->SolicitudSop;

        $diagnosticosPreSop = $solicitudSop->Diagnosticos;
        $cirugiasPropuestas = $solicitudSop->IntervencionesPivot;

        $diagnosticosPostSop = $reporte->DiagnosticosPostSop;
        $cirugiasRealizadas = $reporte->CirugiasRealizadas;
        $drenajesAnest = $reporte->DrenajesAnest;

        // dd($cirugiasPropuestas);
    @endphp
    
    <table width="100%" border="0">
        <tr>
            <td width="12.5%"></td>
            <td width="12.5%"></td>
            <td width="12.5%"></td>
            <td width="12.5%"></td>
            <td width="12.5%"></td>
            <td width="12.5%"></td>
            <td width="12.5%"></td>
            <td width="12.5%"></td>
        </tr>
        <tr>
            <td colspan="8" class="text-center">
                <span class="title">
                    REPORTE ANESTESIÓLOGO
                </span>
            </td>
        </tr>
        <tr>
            <td colspan="3">
                <div class="card grey">
                    DIAGNÓSTICOS PRE SOP:
                </div>
            </td>
            <td colspan="5">
                <ul class="custom-ul">
                    @foreach ($diagnosticosPreSop as $diagnostico)
                        <li>
                            {{ trim($diagnostico->CodigoCIE10).' - '.$diagnostico->Descripcion }}
                        </li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td colspan="3">
                <div class="card grey">
                    CIRUGÍA PROPUESTA:
                </div>
            </td>
            <td colspan="5">
                <ul class="custom-ul">
                    @foreach ($cirugiasPropuestas as $cirugia)
                        <li>
                            {{ trim($cirugia->Producto->Codigo).' - '.$cirugia->Producto->Nombre }}
                        </li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td colspan="3">
                <div class="card grey">
                    COMORBILIDADES:
                </div>
            </td>
            <td colspan="5">
                
            </td>
        </tr>

        <tr>
            <td colspan="3">
                <div class="card grey">
                    ANESTESIA:
                </div>
            </td>
            <td colspan="2"></td>
            <td colspan="3">
                <div class="card grey">
                    CIRUGÍA:
                </div>
            </td>
        </tr>

        <tr>
            <td colspan="1">
                <div class="card grey">
                    Inicio:
                </div>
            </td>
            <td colspan="2">{{ $reporte->FechaInicioAnestesia? $reporte->FechaInicioAnestesia->format('d/m/Y H:i A'): '' }}</td>
            <td colspan="2"></td>
            <td colspan="1">
                <div class="card grey">
                    Inicio:
                </div>
            </td>
            <td colspan="2">{{ $reporte->FechaInicioCirugia? $reporte->FechaInicioCirugia->format('d/m/Y H:i A'): '' }}</td>
        </tr>
        <tr>
            <td colspan="1">
                <div class="card grey">
                    Fin:
                </div>
            </td>
            <td colspan="2">{{ $reporte->FechaFinAnestesia? $reporte->FechaFinAnestesia->format('d/m/Y H:i A'): '' }}</td>
            <td colspan="2"></td>
            <td colspan="1">
                <div class="card grey">
                    Fin:
                </div>
            </td>
            <td colspan="2">{{ $reporte->FechaFinCirugia? $reporte->FechaFinCirugia->format('d/m/Y H:i A'): '' }}</td>
        </tr>

        <tr>
            <td colspan="3">
                <div class="card grey-bold">
                    DIAGNÓSTICOS POST SOP:
                </div>
            </td>
            <td colspan="5">
                <ul class="custom-ul">
                    @foreach ($diagnosticosPostSop as $dx)
                        <li>
                            {{ $dx->Diagnostico->Codigo.' - '.$dx->Diagnostico->Descripcion }}
                        </li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td colspan="3">
                <div class="card grey-bold">
                    CIRUGÍA REALIZADA:
                </div>
            </td>
            <td colspan="5">
                <ul class="custom-ul">
                    @foreach ($cirugiasRealizadas as $cr)
                        <li>
                            {{ $cr->Cirugia->Codigo.' - '.$cr->Cirugia->Nombre }}
                        </li>
                    @endforeach
                </ul>
            </td>
        </tr>

        <tr>
            <td colspan="7">
                <div class="card grey-bold text-bold" style="font-size: 18px">
                    ¿FUE USTED EL ÚLTIMO ANESTESIÓLOGO EN SOP?:
                </div>
            </td>
            <td colspan="1">
                <div class="card grey text-center">
                    {{ $reporte->UltimoAnestEnSala? 'SI': 'NO' }}
                </div>
            </td>
        </tr>

        <tr>
            <td colspan="3">
                <div class="card grey-bold text-center">
                    ANESTESIA APLICADA:
                </div>
            </td>
            <td colspan="5">
                <div class="card grey-bold text-center">
                    GRAFICA
                </div>
            </td>
        </tr>

        <tr>
            <td colspan="3">
                {{ $reporte->AnestesiaAplicada->Descripcion }}

                @if ($reporte->OtraAnestesiaAplicada)
                    <br>
                    OTRA: {{ $reporte->OtraAnestesiaAplicada }}
                @endif

                <div class="card grey-bold text-center" style="margin-top: 10px;">
                    BALANCE HÍDRICO
                </div>
                {{ $reporte->Balance }}
            </td>
            <td colspan="5" class="text-center">
                <img src="{{$reporte->Grafica}}" alt="" height="200px">
            </td>
        </tr>



        <tr>
            <td colspan="3">
                <div class="card grey-bold text-center">
                    RECUENTO DE GASAS
                </div>
            </td>
            <td colspan="2"></td>
            <td colspan="3">
                <div class="card grey-bold text-center">
                    DRENAJES
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="3">
                {{ $reporte->RecuentoGasa->Descripcion }}

                @if ($reporte->IdTipoRecuentoGasa == 2)
                    <br>
                    <i>
                        {{ $reporte->RecuentoGasasObservacion }}
                    </i>
                @endif
            </td>
            <td colspan="2"></td>
            <td colspan="3">
                <ul class="custom-ul">
                    @foreach ($drenajesAnest as $drenaje)
                        <li>
                            {{ $drenaje->TipoDrenaje->Descripcion.' ('.$drenaje->Cantidad.')' }}
                            @if ($drenaje->Observacion)
                                <div>
                                    <i>{{ $drenaje->Observacion }}</i>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </td>
        </tr>


        <tr>
            <td colspan="2">
                <div class="card grey-bold text-center">
                    INDUCCIÓN
                    <br><br>
                </div>
            </td>
            <td colspan="2">
                <div class="card grey-bold text-center">
                    MANTENIMIENTO
                    <br><br>
                </div>
            </td>
            <td colspan="2">
                <div class="card grey-bold text-center">
                    RECUPERACIÓN POST ANESTESICA
                </div>
            </td>
            <td colspan="2">
                <div class="card grey-bold text-center">
                    CONDICIONES AL ABANDONAR SOP
                </div>
            </td>
        </tr>

        <tr>
            <td colspan="2">{{ $reporte->Induccion }}</td>
            <td colspan="2">{{ $reporte->Mantenimiento }}</td>
            <td colspan="2">{{ $reporte->RecuperacionPostAnestesica }}</td>
            <td colspan="2">{{ $reporte->CondicionAbandonarSop }}</td>
        </tr>

        <tr>
            <td colspan="8">
                <div class="card grey-bold">
                    INDICACIONES:
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="8">{{ $reporte->Indicaciones }}</td>
        </tr>

        <tr>
            <td colspan="3">
                <div class="card grey-bold">
                    DESTINO DEL PACIENTE:
                </div>
            </td>
            <td colspan="5">
                <div class="card grey">
                    {{ $reporte->DestinoPaciente->Descripcion }}
                    @switch($reporte->IdDestinoPaciente)
                        @case(4)
                            {{ ': '.$reporte->ServicioDestino->Nombre }}
                            @break
                        @case(5)
                            {{ ': '.$reporte->OtroDestinoPaciente }}
                            @break
                        @default
                    @endswitch
                </div>
            </td>
        </tr>

    </table>
</body>
</html>