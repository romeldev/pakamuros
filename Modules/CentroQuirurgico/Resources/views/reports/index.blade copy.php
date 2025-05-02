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
            <div class="" >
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
                    <td class="cell nb title" colspan="15">HOJA GRÁFICA DE ANESTESIA   <br>DE ENFERMERIA</td>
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



                <!-- break -->
                <tr>
                    <td colspan="30" class="cell-break"></td>
                </tr>
                <!-- FECHA -->


                <tr>
                    <td class="cell" colspan="9">FECHA</td>
                    @foreach ($datos['fecha'] as $fecha)
                        <td class="cell text-center" style="font-size: 8px" colspan="1">{{ $fecha }}</td>
                    @endforeach
                </tr>
                <!-- SIGNOS -->
                <tr>
                    <td class="cell" colspan="3">PA</td>
                    <td class="cell" colspan="3">TEMP</td>
                    <td class="cell" colspan="3">FC</td>
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class="cell text-center" style="font-size: 8px" colspan="1">{{ $hora }}</td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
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
                    @foreach ($datos['Intervalos'] as $hora)
                        <td class=" "> </td>
                    @endforeach
                </tr>


                <tr>
                    <td colspan="30" class="cell-break bg-grey"></td>
                </tr>

                <!-- SATURACION -->
                <tr>
                    <td class="cell" colspan="9">Sat O2 (%)</td>

                  

                    @foreach ($datos['PesosTallas'] as $fecha => $datos)
                        <td class="cell">{{ $datos['Sato2'] ?? 'N/A' }}</td>
                    @endforeach


                </tr>
                <!-- break -->
                <tr>
                    <td colspan="30" class="cell-break bg-grey"></td>
                </tr>


                {{-- <tr>
                    <td class="cell" colspan="14">Medicamentos</td>
                    <td class="cell" colspan="3">Vía</td>
                    <td class="cell" colspan="13">Dosis</td>
                </tr>
                
                @foreach ($recetaData as $receta)  <!-- Cambiado para recorrer la colección -->
                    @foreach ($receta->cabecerasReceta as $cabecera)
                        <tr style="background-color:#007bff;color:white;">
                            <td class="cell" colspan="30">
                                Receta ID: {{ $cabecera->IdReceta }}
                            </td>
                        </tr>
                        
                        @php
                            $medicamentos = [];
                        @endphp
                
                        @foreach ($cabecera->detalles as $detalle)
                            @foreach ($detalle->detallesDosis as $dosis)
                                @php
                                    $nombreMedicamento = $dosis->item->Nombre ?? 'No especificado';
                                    $via = $dosis->IdVia == 1 ? 'Oral' : 'Otro';
                                    
                                    if (isset($medicamentos[$nombreMedicamento])) {
                                        $medicamentos[$nombreMedicamento]['dosis'][] = $dosis->Dosis;
                                    } else {
                                        $medicamentos[$nombreMedicamento] = [
                                            'nombre' => $nombreMedicamento,
                                            'via' => $via,
                                            'dosis' => [$dosis->Dosis],
                                        ];
                                    }
                                @endphp
                            @endforeach
                        @endforeach
                
                        @foreach ($medicamentos as $medicamento)
                            <tr>
                                <td class="cell" colspan="14">{{ $medicamento['nombre'] }}</td>
                                <td class="cell" colspan="3">{{ $medicamento['via'] }}</td>
                                <td class="cell" colspan="13">{{ implode(', ', $medicamento['dosis']) }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                @endforeach
                 






                <!-- Hemoderivados -->
                {{-- <tr>
                <td class="cell" colspan="9">Hemoderivados</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr> --}}
                <!-- break -->
                {{-- <tr><td colspan="30" class="cell-break bg-grey"></td></tr> --}}

                {{-- EGRESOS EN 24 HORAS --}}
                <!-- Diuresis -->
                {{-- <tr>
                <td class="cell" colspan="3" rowspan="7">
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
            </tr> --}}
                <!-- Deposición -->
                {{-- <tr>
                <td class="cell" colspan="6">Deposición</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['DEP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['DEP']?? null }}</td>
            </tr> --}}
                <!-- Vómito -->
                {{-- <tr>
                <td class="cell" colspan="6">Vómito</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['VOM']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['VOM']?? null }}</td>
            </tr> --}}
                <!-- Aspiración -->
                {{-- <tr>
                <td class="cell" colspan="6">Aspiración</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['ASP']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['ASP']?? null }}</td>
            </tr> --}}
                <!-- Drenaje -->
                {{-- <tr>
                <td class="cell" colspan="6">Drenaje</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['DRE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['DRE01']?? null }}</td>
            </tr> --}}
                <!-- Otros #1 -->
                {{-- <tr>
                <td class="cell" colspan="6">Otros #1</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['OE01']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['OE01']?? null }}</td>
            </tr> --}}
                <!-- Otros #2 -->
                {{-- <tr>
                <td class="cell" colspan="6">Otros #2</td>
                <td class="cell" colspan="3">{{ $egresos24[0]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[1]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[2]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[3]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[4]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[5]['OE02']?? null }}</td>
                <td class="cell" colspan="3">{{ $egresos24[6]['OE02']?? null }}</td>
            </tr> --}}

                {{-- PESO Y TALLA --}}
                {{-- <tr>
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
            </tr> --}}
            </table>
            
            <hr>
            <div style="margin-top: 350px;"></div>
            @include('centroquirurgico::reports.medicamentos', [
                'datos' => $recetaData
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
