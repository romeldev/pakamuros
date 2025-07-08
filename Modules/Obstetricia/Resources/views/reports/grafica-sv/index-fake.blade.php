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

        $fakeData = function($min, $max, $cant=21) {
            $arr = [];
            for ($i = 0; $i < $cant; $i++) {

                $x = $i + mt_rand(100000, 900000)/1000000.0;

                $y = rand($min, $max) + mt_rand(100000, 900000)/1000000.0;

                $arr[] = [$x, $y];
            }

            return $arr;
        };



        $wCell = 30;

        $hCell = 20;

        $hCell2 = 28;


        $fontSize = 10;


        $totalRows = 67;


        $wc = 30; //ancho de la grilla
        $hc = 11; //alto de la grilla

        $x0 = 9 * $wc;
        $y0 = 67 * $hc;




        $datasets = [
            // 'PA' => [
            //     'minValue' => 0,
            //     'maxValue' => 300,
            //     'center' => [15, 121],
            //     'color' => 'grey',
            //     'circle' => false,
            //     'data' => [],
            //     'minCell' => 36,
            //     'maxCell' => 66,
            // ],
            'TEMP' => [
                'minValue' => 35,
                'maxValue' => 41,
                'center' => [105, 286],
                'color' => 'green',
                'circle' => true,
                'data' => $fakeData(35, 40),
                // 'data' => [
                //     [0.5, 40],
                //     [0.7, 40],
                //     [1.5, 36],
                //     [2.5, 37],
                //     [3.5, 41.5],
                //     [4.5, 34.5],
                // ],
                'minCell' => 36, //celda de referencia
                'maxCell' => 66,
            ],
            'FC' => [
                'minValue' => 40,
                'maxValue' => 160,
                'center' => [195, 616],
                'color' => 'red',
                'circle' => true,
                'data' => $fakeData(40, 160),
                'minCell' => 1,
                'maxCell' => 61
            ],
            'FR' => [
                'minValue' => 10,
                'maxValue' => 70,
                'center' => [105, 671],
                'color' => 'blue',
                'circle' => true,
                'data' => $fakeData(10, 70),
                'minCell' => 1,
                'maxCell' => 31,
            ],
        ];


        // dd($datasets);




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
                    @include('enfermeria::reports.grafica-sv.polyline', [
                        'dataset' => $dataset,
                    ])
                @endif
            @endforeach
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
                <td class="cell nb" rowspan="5" colspan="3">
                    <img src="{{ $logoHospital }}" alt="hospital" width="100%">
                </td>
                <td class="cell nb title" rowspan="5" colspan="15">HOJA GRÁFICA DE SIGNOS VITALES <br>DE OBSTETRICIA</td>
                <td class="cell nb br" rowspan="5" colspan="3" style="padding:1px">
                    <img src="{{ $logoRegion }}" alt="region" width="100%">
                </td>
                <td class="cell" colspan="9">ALERGIA A MEDICAMENTOS</td>
            </tr>
            <tr>
                <td class="cell text-left" colspan="9">SI/NO</td>
            </tr>
            <tr>
                <td class="cell text-left" colspan="9">ESPECIFÍQUE:</td>
            </tr>
            <tr>
                <td class="cell text-left" colspan="9">FECHA</td>
            </tr>
            <tr>
                <td class="cell text-left" colspan="9">INGRESO</td>
            </tr>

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
                <td class="cell" colspan="6"></td>
                <td class="cell" colspan="6"></td>
                <td class="cell" colspan="6"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="6"></td>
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
                <td class="cell" colspan="6"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="6"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="6"></td>
                <td class="cell" colspan="6"></td>
            </tr>

            <!-- break -->
            <tr><td colspan="30" class="cell-break"></td></tr>
            <!-- FECHA -->
            <tr>
                <td class="cell" colspan="9">FECHA</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
            <tr>
                <td class="cell" colspan="9">Días de hospitalización</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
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
                <td class="nb" rowspan="2">105</td>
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

            <!-- Diuresis -->
            <tr>
                {{-- <td class="cell text-vertical" colspan="3" rowspan="7">
                    EGRESOS EN<br>24 HORAS
                </td> --}}
                <td class="cell" colspan="3" rowspan="7">
                    {{-- <img src="{{ asset('build/img/egresos_24h.png')}}" alt="" width="28px"> --}}
                    <img src="{{imgInLine('build/img/egresos_24h.png')}}" alt="" width="28px">
                </td>
                <td class="cell" colspan="6">Diuresis</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
            <!-- Deposición -->
            <tr>
                <td class="cell" colspan="6">Deposición</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
            <!-- Vómito -->
            <tr>
                <td class="cell" colspan="6">Vómito</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>

            <!-- Aspiración -->
            <tr>
                <td class="cell" colspan="6">Aspiración</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
            <!-- Drenaje -->
            <tr>
                <td class="cell" colspan="6">Drenaje</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
            <!-- Blank -->
            <tr>
                <td class="cell" colspan="6"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
            <!-- Blank -->
            <tr>
                <td class="cell" colspan="6"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
            <!-- PESO -->
            <tr>
                <td class="cell" colspan="9">PESO</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
            <!-- TALLA -->
            <tr>
                <td class="cell" colspan="9">TALLA</td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
                <td class="cell" colspan="3"></td>
            </tr>
        </table>

    </div>
</body>
</html>

