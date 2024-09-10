@php
    $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
    $getValue = function($codigo) use($datosGenerales) {
        return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
    };

    $nombre =  $getValue('NOMBRE');
    $ruc =  $getValue('RUC_EESS');
    $direccion =  $getValue('DIRECCION');
    $telefono =  $getValue('TELEFONO');

    $ingreso = $triaje->ingreso;
    $sv = $ingreso->signosVitales;

    $filiacion = $ingreso->sisFiliacion;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ticket</title>
    {{-- <link rel="stylesheet" href="{{ asset('/css/ticket.css') }}"> --}}

    {!! cssInline('css/ticket.css') !!}
</head>
<style>
     .bordered {
        border: 2px black solid;
    }

    .table {
        width: 100% !important;
        border-collapse: collapse;
    }

    .text-italic { font-style: italic; }

    .text-bold { font-weight: bold !important; }

    .text-center { text-align: center }

    .text-right { text-align: right }
</style>
<body>
    <div class="text-center">
        {{-- <img src="{{ asset('img/hosp-logo.jpg') }}" alt="Logo" style="height: 50px;"> --}}
        <img src="{{ imgInline('img/hosp-logo.jpg') }}" alt="Logo" style="height: 50px;">
        <div class="text-bold" style="font-size: 12px">{{ $nombre }}</div>
        <div style="font-size: 9px;">RUC: {{ $ruc }}</div>
        <div style="font-size: 9px;">{{ $direccion }}</div>
        <div style="font-size: 9px;">TEL: {{ $telefono }}</div>
    </div>
    <hr class="line" style="margin: 4px">
    <div style="font-size: 12px;"><!-- cuerpo -->
        <table class="table" width="100%">
            <tr>
                <td class="text-bold text-center">TRIAJE DE EMERGENCIA N°{{$triaje->IdTriaje}}</td>
            </tr>
            <tr>
                <td class="text-bold" style="padding-top: 10px;">1. DATOS DEL PACIENTE</td>
            </tr>
            <tr>
                <td>{{ucwords(mb_convert_case($ingreso->NombresApellidos, MB_CASE_LOWER, "UTF-8"))}}</td>
            </tr>
            <tr>
                <td>F.Nacimiento: {{ $ingreso->FechaNacimiento? $ingreso->FechaNacimiento->format('d/m/Y'): null }}</td>
            </tr>
            <tr>
                <td>Edad: {{$ingreso->EdadDescripcion }}</td>
            </tr>
            <tr>
                <td>Sexo: {{$ingreso->tipoSexo->Descripcion }}</td>
            </tr>
            <tr>
                <td>{{ $ingreso->docIdentidad->Descripcion }}: {{ $ingreso->NroDocumento }}</td>
            </tr>
    
            @if ($filiacion->idSiasis)
                <tr>
                    <td>SIS: {{ $filiacion->AfiliacionTipoFormato }} - {{ $filiacion->AfiliacionNroFormato }}</td>
                </tr>
            @endif
    
            <tr>
                <td class="text-bold" style="padding-top: 10px;">2. SIGNOS VITALES</td>
            </tr>
            <tr>
                <td>
                    <table class="table">
                        <tr>
                            <td>
                                Temp: {{ $sv->Temp }} °C <br>
                                FC: {{ $sv->Fc }} l.p.m <br>
                                FR: {{ $sv->Fr }} r.p.m <br>
                                PA: {{ $sv->Presion }} mmHg <br>
                            </td>
                            <td>
                                SpO2: {{ $sv->Sato2 }} % <br>
                                Peso: {{ $sv->Peso }} kg <br>
                                Talla: {{ $sv->Talla }} cm <br>
                                PAB: {{ $sv->Pab }} cm <br>
                                <br>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td class="text-bold" style="padding-top: 10px;">3. DIAGNÓSTICO</td>
            </tr>
            @foreach ($triaje->triajeDiagnosticos as $item)
                <tr>
                    <td>
                        {{ $item->diagnostico->Codigo }}:
                        {{ $item->diagnostico->Descripcion }}
                        ({{ $item->subclasificacionDx->Descripcion }})
                    </td>
                </tr>
            @endforeach
    
            <tr>
                <td class="text-bold" style="padding-top: 10px;">5. GRAVEDAD</td>
            </tr>
            <tr>
                <td>{{ $triaje->tipoGravedad->Descripcion }}</td>
            </tr>
            <tr>
                <td class="text-bold" style="padding-top: 10px;">6. CAUSA DE MORBILIDAD</td>
            </tr>
            <tr>
                <td>{{ $triaje->causaEM->Descripcion }}</td>
            </tr>
    
            <tr>
                <td class="text-bold" style="padding-top: 10px;">7. SERVICIO DE ATENCION</td>
            </tr>
            <tr>
                <td>{{ ucwords(mb_convert_case($triaje->servicio->Nombre, MB_CASE_LOWER, "UTF-8")) }}</td>
            </tr>


            <tr>
                <td class="td-firma">
                    <div class="firma">
                        {{ $triaje->Usuario->ApellidosNombres }} <br>
                        
                        @if( trim($triaje->Usuario->Medico->Colegiatura) !== '' )
                            CMP: {{ $triaje->Usuario->Medico->Colegiatura }}
                        @endif
                    </div>
                </td>
            </tr>

            <tr class="text-right text-italic">
                <td>F.Ingreso: {{ $triaje->FechaCreacion->format('d/m/Y H:i') }}</td>
            </tr>
    
        </table>
        <br><br><br><br><br><br><br><br><br>.
    </div><!-- fin cuerpo -->

    <style>
        .td-firma {
            height: 150px;
            /* background: rgb(219, 185, 227); */
            text-align: center;
            vertical-align: bottom;
        }

        .firma {
            display: inline-block;
            padding: 5px 20px;
            border-top: 2px dotted black;
        }
    </style>
</body>
</html>