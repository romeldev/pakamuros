<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Grafica SV</title>

    {{-- importar grafica-sv.css --}}
    {{-- <link rel="stylesheet" href="{{ asset('build/css/grafica-sv.css') }}"> --}}
    {!! cssInline('build/css/grafica-sv.css') !!}
</head>
<body>

    @php
        $logoHospital = logoHospital('base64');
        $logoRegion = logoRegion('base64');

        $wCell = 30;
        $hCell = 20;
        $hCell2 = 28;
        $fontSize = 10;
        $totalRows = 67;

        $wc = 30; //ancho de la grilla
        $hc = 11; //alto de la grilla
        $x0 = 9 * $wc;
        $y0 = 67 * $hc;

        $pesosTallas = array_values($datos['PesosTallas']);
        $egresos24 = array_values($datos['Egresos24']);

        $sv = collect($datos['SignosVitales']);
        $fechaInicio = $datos['FechaInicio'];
        foreach (range(0,6) as $value) { // para los 7 dias por hoja
            $fechaActual = $fechaInicio->copy()->addDays($value)->format('Y-m-d');
            $dataByFecha = $sv[$fechaActual] ?? [];
            foreach (range(0,2) as $turno) {
                $registro = collect($dataByFecha)->filter(function ($item) use ( $turno) { // mostrar la primera toma por turno
                            return  $item["NumeroTurno"] == $turno;
                        })->sortBy("NumeroTurno")->first();
                if($registro)
                    $sato[]= ['Sato2' => $registro['Sato2']];
                else $sato[] = ['Sato2' => ''];
            }
        }
        
        $fechaIngreso = $atencion->EmerHosp ? $atencion->EmerHosp->AtencionE->FechaIngreso : $atencion->FechaIngreso;
        $fechaDesocupacion  = $estancia->FechaDesocupacion ?? now();
        
        $diasTranscurridos = function($fecha) use($sv, $fechaIngreso, $fechaDesocupacion){
            if($fecha->format('Y-m-d') <= $fechaDesocupacion->format('Y-m-d')){
                if(isset($sv[$fecha->format('Y-m-d')]) && count($sv[$fecha->format('Y-m-d')])>0)
                    return $fechaIngreso->diff($fecha)->days+1;
                else return '';
            }
            return '';
        };

        //dd($datasets);
    @endphp


    @php
        echo "
            <style>
                body {
                    margin: 0;
                    padding: 0;
                    background: none;
                    font-family: 'Verdana';
                    font-size: {$fontSize}px;
                }

                .td-size {
                    width: {$wCell}px !important;
                }

                td.cell {
                    height: {$hCell}px;
                }


                tr.nb, td.nb {
                    border: none !important;
                }

                tr.bt, td.bt {
                    border-top: 1px solid black !important;
                }

                tr.br, td.br {
                    border-right: 1px solid black !important;
                }

                tr.bb, td.bb {
                    border-bottom: 1px solid black !important;
                }

                tr.bl, td.bl {
                    border-left: 1px solid black !important;
                }
            </style>
        ";
    @endphp

    <div class="container">

        <svg class="svg-sv">
            @foreach ($datasets as $dataset)
                @if ($dataset['circle'])
                    @include('enfermeria::reports.grafica-sv.circle', [
                        'color' => $dataset['color'],
                        'x' => $dataset['center'][0],
                        'y' => $dataset['center'][1],
                    ])
                @endif


                @if (count($dataset['data']))
                    @if($dataset['type']=='lineas')
                        @include('enfermeria::reports.grafica-sv.polyline', [
                            'dataset' => $dataset,
                        ])
                    @endif
                    @if($dataset['type']=='lineas-temp')
                        @include('enfermeria::reports.grafica-sv.polyline-temp', [
                            'dataset' => $dataset,
                        ])
                    @endif
                    @if($dataset['type']=='barras')
                        @include('enfermeria::reports.grafica-sv.barras', [
                            'dataset' => $dataset,
                        ])
                    @endif
                @endif


            @endforeach

            @include('enfermeria::reports.grafica-sv.linea-control')
        </svg>

        <table class="table ">
            <!-- size -->
            <tr class="tr-cell">
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
                <td class="td-cell td-size"></td>
            </tr>

            <!-- CABECERA -->
            <tr>
                <td class="cell nb" colspan="3">
                    <img src="{{ $logoHospital }}" alt="hospital" width="100%">
                </td>
                <td class="cell nb title" colspan="15">HOJA GRÁFICA DE SIGNOS VITALES <br>DE ENFERMERIA</td>
                <td class="cell nb br" colspan="3" style="padding:1px">
                    <img src="{{ $logoRegion }}" alt="region" width="100%">
                </td>
                <td class="cell" colspan="9">
                    <div style="background: none; min-height: 105px !important">
                        <div class="text-center text-bold" style="height: 21px !important">ALERGIA A MEDICAMENTOS</div>
                        <div class="text-center" style="height: 21px !important; padding-left: 5px;">
                            <label style="margin-right: 50px">
                                <span>SI</span>
                                <div class="cuadrado"></div>
                            </label>

                            <label>
                                <span>NO</span>
                                <div class="cuadrado"></div>
                            </label>
                        </div>
                        <div class="text-left" style="height: 42px !important; padding-left: 5px;">ESPECIFÍQUE:</div>
                        <div class="text-left" style="height: 21px !important; padding-left: 5px;">
                            <b>INGRESO DE INGRESO: </b> {{ $atencion->FechaHoraIngreso->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </td>
            </tr>



            @php
                $fechaInicio = $datos['FechaInicio'];
                $edad = $fechaInicio->diffInYears($atencion->Paciente->FechaNacimiento);
                $filiacion = $atencion->DatosAdicionales->SisFiliacion;
            @endphp
            <!-- PACIENTE -->
            <tr class="bg-grey">
                <td class="cell" colspan="6">APELLIDO PATERNO</td>
                <td class="cell" colspan="6">APELLIDO MATERNO</td>
                <td class="cell" colspan="6">NOMBRE</td>
                <td class="cell" colspan="3">EDAD</td>
                <td class="cell" colspan="3">SEXO</td>
                <td class="cell" colspan="6">HC</td>
            </tr>
            <tr>
                <td class="cell" colspan="6">{{ $atencion->Paciente->ApellidoPaterno }}</td>
                <td class="cell" colspan="6">{{ $atencion->Paciente->ApellidoMaterno }}</td>
                <td class="cell" colspan="6">{{ $atencion->Paciente->Nombres }}</td>
                <td class="cell" colspan="3">{{ $edad }}</td>
                <td class="cell" colspan="3">{{ $atencion->Paciente->Sexo->Descripcion }}</td>
                <td class="cell" colspan="6">{{ $atencion->Paciente->NumeroHistoria }}</td>
            </tr>

            <!-- break -->
            <tr><td colspan="30" class="cell-break"></td></tr>
            <!-- UPS -->
            <tr class="bg-grey">
                <td class="cell" colspan="6">UPS</td>
                <td class="cell" colspan="3">PISO</td>
                <td class="cell" colspan="6">SERVICIO</td>
                <td class="cell" colspan="3">CAMA</td>
                <td class="cell" colspan="6">TIPO DE SEGURO</td>
                <td class="cell" colspan="6">N° DE SEGURO</td>
            </tr>
            <tr>
                <td class="cell" colspan="6">{{ $estancia->Servicio->Especialidad->Ups->Denominacion ?? '' }}</td>
                <td class="cell" colspan="3">{{ $estancia->Servicio->Especialidad->Piso ?? ''}}</td>
                <td class="cell" colspan="6">{{ $estancia->Servicio->Nombre ?? ''}}</td>
                <td class="cell" colspan="3">{{ $estancia->Cama->Codigo ?? ''}}</td>
                <td class="cell" colspan="6">{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
                <td class="cell" colspan="6">{{ $filiacion->CodigoAsegurado }}</td>
            </tr>



            <!-- break -->
            <tr><td colspan="30" class="cell-break"></td></tr>
            <!-- FECHA -->
            <tr>
                <td class="cell" colspan="9">FECHA</td>
                <td class="cell" colspan="3">{{ $fechaInicio->clone()->addDays(0)->format('d/m/Y') }}</td>
                <td class="cell" colspan="3">{{ $fechaInicio->clone()->addDays(1)->format('d/m/Y') }}</td>
                <td class="cell" colspan="3">{{ $fechaInicio->clone()->addDays(2)->format('d/m/Y') }}</td>
                <td class="cell" colspan="3">{{ $fechaInicio->clone()->addDays(3)->format('d/m/Y') }}</td>
                <td class="cell" colspan="3">{{ $fechaInicio->clone()->addDays(4)->format('d/m/Y') }}</td>
                <td class="cell" colspan="3">{{ $fechaInicio->clone()->addDays(5)->format('d/m/Y') }}</td>
                <td class="cell" colspan="3">{{ $fechaInicio->clone()->addDays(6)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="cell" colspan="9">Días de hospitalización</td>
                <td class="cell" colspan="3">{{ $diasTranscurridos($fechaInicio->clone()->addDays(0)) }}</td>
                <td class="cell" colspan="3">{{ $diasTranscurridos($fechaInicio->clone()->addDays(1)) }}</td>
                <td class="cell" colspan="3">{{ $diasTranscurridos($fechaInicio->clone()->addDays(2)) }}</td>
                <td class="cell" colspan="3">{{ $diasTranscurridos($fechaInicio->clone()->addDays(3)) }}</td>
                <td class="cell" colspan="3">{{ $diasTranscurridos($fechaInicio->clone()->addDays(4)) }}</td>
                <td class="cell" colspan="3">{{ $diasTranscurridos($fechaInicio->clone()->addDays(5)) }}</td>
                <td class="cell" colspan="3">{{ $diasTranscurridos($fechaInicio->clone()->addDays(6)) }}</td>
            </tr>
            <tr>
                <td class="cell" colspan="9">Días de menstruación</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
            <tr>
                <td class="cell" colspan="9">Operación realizada</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
            <tr>
                <td class="cell" colspan="9">Días post operación</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>

            <!-- SIGNOS -->
            <tr>
                <td class="cell" colspan="3">PA</td>
                <td class="cell" colspan="3">TEMP</td>
                <td class="cell" colspan="3">FC</td>
                <td class="cell">M</td>
                <td class="cell">T</td>
                <td class="cell">N</td>
                <td class="cell">M</td>
                <td class="cell">T</td>
                <td class="cell">N</td>
                <td class="cell">M</td>
                <td class="cell">T</td>
                <td class="cell">N</td>
                <td class="cell">M</td>
                <td class="cell">T</td>
                <td class="cell">N</td>
                <td class="cell">M</td>
                <td class="cell">T</td>
                <td class="cell">N</td>
                <td class="cell">M</td>
                <td class="cell">T</td>
                <td class="cell">N</td>
                <td class="cell">M</td>
                <td class="cell">T</td>
                <td class="cell">N</td>
            </tr>
            <!-- 1 (200, 41) -->
            <tr class="nb bl">
                <td class="nb" rowspan="2">300</td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">41</td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 2 -->
            <tr class="nb bl">
                {{-- <td></td> --}}
                {{-- <td></td> --}}
                <td class="nb bt br"></td>
                <td class="nb"></td>
                <td class="nb bt br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 3 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 4 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 5 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 6 (250, 40, 160) -->
            <tr class="nb bl">
                <td class="nb" rowspan="2">250</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">40</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">160</td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 7 -->
            <tr class="nb bl">
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 8 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 9 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 10 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 11 (200, 39, 150) -->
            <tr class="nb bl">
                <td class="nb" rowspan="2">200</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">39</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">150</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 12 -->
            <tr class="nb bl">
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 13 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 14 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 15 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 16 (150, 38, 140) -->
            <tr class="nb bl">
                <td class="nb" rowspan="2">150</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">38</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">140</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 17 -->
            <tr class="nb bl">
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 18 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 19 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 20 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 21 (100, 37, 130) -->
            <tr class="nb bl">
                <td class="nb" rowspan="2">100</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">37</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">130</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 22 -->
            <tr class="nb bl">
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 23 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 24 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 25 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 26 (50, 36, 120) -->
            <tr class="nb bl">
                <td class="nb" rowspan="2">50</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">36</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">120</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 27 -->
            <tr class="nb bl">
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 28 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 29 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 30 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 31 (0, 35, 110) -->
            <tr class="nb bl">
                <td class="nb" rowspan="2">0</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">35</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">110</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 32 -->
            <tr class="nb bl">
                {{-- <td></td> --}}
                <td class="nb bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb bt br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 33 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 34 (FR) -->
            <tr class="nb bl">
                <td colspan="3" rowspan="2" class="nb bb bt"></td>
                <td colspan="3" rowspan="2" class="nb bb bt br">FR</td>
                {{-- <td></td>
                <td></td> --}}
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 35 -->
            <tr class="nb bl">
                {{-- <td></td> --}}
                {{-- <td></td> --}}
                {{-- <td></td> --}}
                {{-- <td></td> --}}
                {{-- <td></td> --}}
                {{-- <td></td> --}}
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 36 (X, 70, 100) -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">70</td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">100</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 37 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 38 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 39 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 40 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 41 (X, 60, 90) -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">60</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">90</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 42 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 43 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 44 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 45 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 46 (X, 50, 80) -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">50</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">80</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 47 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 48 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 49 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 50 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 51 (X, 40, 70) -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">40</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">70</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 52 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 53 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 54 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 55 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 56 (X, 30, 60) -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">30</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">60</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 57 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 58 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 59 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 60 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 61 (X, 20, 50) -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">20</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">50</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 62 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb br bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 63 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 64 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 65 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 66 (X, 10, 40) -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">10</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td class="nb" rowspan="2">40</td>
                <td class="nb br"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <!-- 67 -->
            <tr class="nb bl">
                <td class="nb"></td>
                <td class="nb"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb bt"></td>
                <td class="nb"></td>
                {{-- <td></td> --}}
                <td class="nb bt"></td>
                <td class="nb"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>

            <!-- SATURACION -->
            <tr>
                <td class="cell" colspan="9">Sat O2 (%)</td>
                {{--<td class="cell" colspan="3">{{ $pesosTallas[0]['Sato2']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[1]['Sato2']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[2]['Sato2']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[3]['Sato2']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[4]['Sato2']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[5]['Sato2']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[6]['Sato2']?? null }}</td>--}}
                @foreach(range(0, 20) as $index)
                    <td class="cell">{{ $sato[$index]['Sato2']}}</td>
                @endforeach


            </tr>
            <!-- break -->
            <tr><td colspan="30" class="cell-break bg-grey"></td></tr>
            <!-- Hemoderivados -->
            <tr>
                <td class="cell" colspan="9">Hemoderivados</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
            <!-- break -->
            <tr><td colspan="30" class="cell-break bg-grey"></td></tr>

            {{-- EGRESOS EN 24 HORAS --}}
            <!-- Diuresis -->
            <tr>
                <td class="cell" colspan="3" rowspan="7">
                    {{-- <img src="{{ asset('build/img/egresos_24h.png')}}" alt="" width="28px"> --}}
                    <img src="{{ imgInline('build/img/egresos_24h.png') }}" alt="" width="28px">
                </td>
                <td class="cell" colspan="6">Diuresis</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['DIUR']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['DIUR']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['DIUR']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['DIUR']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['DIUR']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['DIUR']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['DIUR']?? null }}</td>
            </tr>
            <!-- Deposición -->
            <tr>
                <td class="cell" colspan="6">Deposición</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['DEP']?? null }}</td>
            </tr>
            <!-- Vómito -->
            <tr>
                <td class="cell" colspan="6">Vómito</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['VOM']?? null }}</td>
            </tr>
            <!-- Aspiración -->
            <tr>
                <td class="cell" colspan="6">Aspiración</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['ASP']?? null }}</td>
            </tr>
            <!-- Drenaje -->
            <tr>
                <td class="cell" colspan="6">Drenaje</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['DRE01']?? null }}</td>
            </tr>
            <!-- Otros #1 -->
            <tr>
                <td class="cell" colspan="6">Otros #1</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['OE01']?? null }}</td>
            </tr>
            <!-- Otros #2 -->
            <tr>
                <td class="cell" colspan="6">Otros #2</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['OE02']?? null }}</td>
            </tr>

            {{-- PESO Y TALLA --}}
            <tr>
                <td class="cell" colspan="9">PESO</td>
                <td class="cell" colspan="3">{{ $pesosTallas[0]['Peso']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[1]['Peso']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[2]['Peso']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[3]['Peso']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[4]['Peso']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[5]['Peso']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[6]['Peso']?? null }}</td>
            </tr>
            <tr>
                <td class="cell" colspan="9">TALLA</td>
                <td class="cell" colspan="3">{{ $pesosTallas[0]['Talla']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[1]['Talla']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[2]['Talla']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[3]['Talla']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[4]['Talla']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[5]['Talla']?? null }}</td>
                <td class="cell" colspan="3">{{ $pesosTallas[6]['Talla']?? null }}</td>
            </tr>
        </table>

    </div>
</body>
</html>
