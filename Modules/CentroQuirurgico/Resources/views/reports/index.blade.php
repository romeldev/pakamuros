<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Grafica SV</title>

    {{-- importar grafica-sv.css --}}
    {{-- <link rel="stylesheet" href="{{ asset('build/css/grafica-sv.css') }}"> --}}
    {!! cssInline('build/css/grafica-cq.css') !!}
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

        // $data = collect($datos['SignosVitales']);
        // $fechaInicio = $datos['FechaInicio'];
        // foreach (range(0,6) as $value) { // para los 7 dias por hoja
        //     $fechaActual = $fechaInicio->copy()->addDays($value)->format('Y-m-d');
        //     $dataByFecha = $data[$fechaActual] ?? [];
        //     foreach (range(0,2) as $turno) {
        //         $registro = collect($dataByFecha)->filter(function ($item) use ( $turno) { // mostrar la primera toma por turno
        //                     return  $item["NumeroTurno"] == $turno;
        //                 })->sortBy("NumeroTurno")->first();
        //         if($registro)
        //             $sato[]= ['Sato2' => $registro['Sato2']];
        //         else $sato[] = ['Sato2' => ''];
        //     }
        // }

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

                .circulo {
                    position: absolute;
                    top: -15%;
                    left: -15%;
                    width: 30px;
                    height: 30px;
                    border: 2px solid #fff;
                    transform: translate(-30%, -30%);
                    border-radius: 999999px;
                    pointer-events: none;
                }
                .circulo.rojo {
                    border-color: red
                }
                .circulo.azul {
                    border-color: blue
                }
            </style>
        ";
    @endphp

    <div class="container">

        {{-- <svg class="svg-sv"> --}}
        <svg class="svg-sv" style="width: 100%">
            @foreach ($datasets as $dataset)
                @if ($dataset['circle'])
                    @include('centroquirurgico::reports.grafica-sv.circle', [
                        'color' => $dataset['color'],
                        'x' => $dataset['center'][0],
                        'y' => $dataset['center'][1],
                    ])
                @endif


                @if (count($dataset['data']))
                    @if ($dataset['type'] == 'lineas')
                        @include('centroquirurgico::reports.grafica-sv.polyline', [
                            'dataset' => $dataset,
                        ])
                    @endif
                    @if ($dataset['type'] == 'lineas-temp')
                        @include('centroquirurgico::reports.grafica-sv.polyline-temp', [
                            'dataset' => $dataset,
                        ])
                    @endif
                    @if ($dataset['type'] == 'barras')
                        @include('centroquirurgico::reports.grafica-sv.barras', [
                            'dataset' => $dataset,
                        ])
                    @endif
                @endif
            @endforeach

            {{-- @include('enfermeria::reports.grafica-sv.linea-control') --}}
            <line x1="255" y1="485" x2="905" y2="485"
                style="stroke:rgb(187, 0, 0);stroke-width:3"></line>
        </svg>

        {{-- <div class="" style="overflow-x: auto"> --}}
        <div class="">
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
                    <td class="cell nb title" colspan="15">HOJA GRÁFICA DE ANESTESIOLOGÍA
                    <td class="cell nb br" colspan="3" style="padding:1px">
                        <img src="{{ $logoRegion }}" alt="region" width="100%">
                    </td>
                    <td class="cell" colspan="9">
                        <div style="background: none; min-height: 105px !important">
                            <div class="text-center text-bold" style="height: 21px !important">ALERGIA A MEDICAMENTOS
                            </div>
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
                            <div class="text-left" style="height: 42px !important; padding-left: 5px;">ESPECIFÍQUE:
                            </div>
                            <div class="text-left" style="height: 21px !important; padding-left: 5px;">
                                <b>INGRESO DE INGRESO: </b> {{ $atencion->FechaHoraIngreso->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </td>
                </tr>



                @php
                    $fechaInicio = $datos['FechaInicio'];
                    // $edad = $fechaInicio->diffInYears($atencion->Paciente->FechaNacimiento);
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
                    {{-- <td class="cell" colspan="3">{{ $edad }}</td> --}}
                    <td class="cell" colspan="3">30</td>
                    <td class="cell" colspan="3">{{ $atencion->Paciente->Sexo->Descripcion }}</td>
                    <td class="cell" colspan="6">{{ $atencion->Paciente->NumeroHistoria }}</td>
                </tr>

                <!-- break -->
                <tr>
                    <td colspan="30" class="cell-break"></td>
                </tr>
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
                    <td class="cell" colspan="6">{{ $estancia->Servicio->Especialidad->Ups->Denominacion ?? '' }}
                    </td>
                    <td class="cell" colspan="3">{{ $estancia->Servicio->Especialidad->Piso ?? '' }}</td>
                    <td class="cell" colspan="6">{{ $estancia->Servicio->Nombre ?? '' }}</td>
                    <td class="cell" colspan="3">{{ $estancia->Cama->Codigo ?? '' }}</td>
                    <td class="cell" colspan="6">{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
                    <td class="cell" colspan="6">{{ $filiacion->CodigoAsegurado }}</td>
                </tr>



                <tr>
                    <td colspan="30" class="cell-break"></td>
                </tr>


                <tr>
                    <td class="cell" colspan="9">FECHA</td>
                    {{-- @foreach ($datos['fecha'] as $fecha)
                        <td class="cell text-center" style="font-size: 8px" colspan="1">{{ $fecha }}</td>
                    @endforeach --}}
                    @php
                        $totalCeldas = 21;
                        $fechas = $datos['fecha'] ?? [];
                        $cantidadFechas = count($fechas);
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class="cell text-center" style="font-size: 8px" colspan="1">
                            {{ $fechas[$i] ?? '' }}
                        </td>
                    @endfor
                </tr>
                {{-- <tr>
                    <td class="cell" colspan="3">PA</td>
                    <td class="cell" colspan="3">TEMP</td>
                    <td class="cell" colspan="3">FC</td>
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class="cell text-center" style="font-size: 8px" colspan="1">{{ $hora }}</td>
                    @endforeach
                </tr> --}}
                <tr>
                    <td class="cell" colspan="3">PA</td>
                    <td class="cell" colspan="3">TEMP</td>
                    <td class="cell" colspan="3">FC</td>

                    @php
                        $totalCeldas = 21; // Nuevo tope de celdas
                        $horas = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class="cell text-center" style="font-size: 8px" colspan="1">
                            {{ $horas[$i] ?? '' }}
                        </td>
                    @endfor
                </tr>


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
                    {{-- @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach --}}
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
                </tr>
                <!-- 26 (50, 36, 120) -->
                <tr class="nb bl">
                    <td class="nb" rowspan="2">50</td>
                    <td class="nb br"></td>
                    <td class="nb"></td>
                    <td class="nb refTemp" style="position: relative" rowspan="2">36<span
                            class="circulo azul"></span></td>
                    <td class="nb br"></td>
                    <td class="nb"></td>
                    <td class="nb" rowspan="2">120</td>
                    <td class="nb br"></td>
                    <td class="nb"></td>
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
                </tr>
                <!-- 56 (X, 30, 60) -->
                <tr class="nb bl">
                    <td class="nb"></td>
                    <td class="nb"></td>
                    <td class="nb"></td>
                    <td class="nb" rowspan="2">30</td>
                    <td class="nb br"></td>
                    <td class="nb"></td>
                    <td class="nb refFC" style="position: relative" rowspan="2">60 <span
                            class="circulo rojo"></span></td>
                    <td class="nb br"></td>
                    <td class="nb"></td>
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
                </tr>
                <!-- 61 (X, 20, 50) -->
                <tr class="nb bl">
                    <td class="nb"></td>
                    <td class="nb"></td>
                    <td class="nb"></td>
                    <td class="nb refFR" style="position: relative" rowspan="2">20 <span
                            class="circulo azul"></span></td>
                    <td class="nb br"></td>
                    <td class="nb"></td>
                    <td class="nb" rowspan="2">50</td>
                    <td class="nb br"></td>
                    <td class="nb"></td>
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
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
                    @php
                        $totalCeldas = 21;
                        $intervalos = $datos['Intervalos'] ?? [];
                    @endphp

                    @for ($i = 0; $i < $totalCeldas; $i++)
                        <td class=" "></td>
                    @endfor
                </tr>


                {{-- <tr>
                    <td colspan="30" class="cell-break bg-grey"></td>
                </tr> --}}

                <!-- SATURACION -->
                {{-- <tr>
                    <td class="cell" colspan="9">Sat O2 (%)</td>
                    @foreach ($datos['PesosTallas'] as $fecha => $datos)
                        <td class="cell">{{ $datos['Sato2'] ?? 'N/A' }}</td>
                    @endforeach
                </tr> --}}
                <tr>
                    <td class="cell" colspan="9">Sat O2 (%)</td>

                    @php
                        $totalCeldas = 21;
                        $pesosTallas = $datos['PesosTallas'] ?? [];
                        $valoresMostrados = 0;
                    @endphp

                    @foreach ($pesosTallas as $fecha => $registro)
                        <td class="cell">{{ $registro['Sato2'] ?? 'N/A' }}</td>
                        @php $valoresMostrados++; @endphp
                    @endforeach

                    @for ($i = $valoresMostrados; $i < $totalCeldas; $i++)
                        <td class="cell"></td>
                    @endfor
                </tr>

                <!-- break -->
                <tr>
                    <td colspan="30" class="cell-break bg-grey"></td>
                </tr>
            </table>

            <hr>
            <div style="margin-top: 350px;"></div>
            @include('centroquirurgico::reports.medicamentos', [
                'datos' => $recetaData,
            ])

        </div>
    </div>
</body>

<script>
    const table = document.querySelector('.table')
    const svg = document.querySelector('.svg-sv');

    const rect = table.getBoundingClientRect();
    svg.setAttribute('width', rect.width);
    svg.setAttribute('height', rect.height);

    console.log(rect);
    console.log(table);

    const cellTemp = document.querySelector('.refTemp')
    const cellFC = document.querySelector('.refFC')
    const cellFR = document.querySelector('.refFR')

    const cellRectTemp = cellTemp.getBoundingClientRect()
    const cellRectFC = cellFC.getBoundingClientRect()
    const cellRectFR = cellFR.getBoundingClientRect()

    const coordTemp = {
        x: cellRectTemp.left - rect.left + cellRectTemp.width / 2,
        y: cellRectTemp.top - rect.top + cellRectTemp.height / 2
    }

    const coordFC = {
        x: cellRectFC.left - rect.left + cellRectFC.width / 2,
        y: cellRectFC.top - rect.top + cellRectFC.height / 2
    }

    const coordFR = {
        x: cellRectFR.left - rect.left + cellRectFR.width / 2,
        y: cellRectFR.top - rect.top + cellRectFR.height / 2
    }

    console.log(coordTemp);
    console.log(coordFC);
    console.log(coordFR);
</script>

</html>
