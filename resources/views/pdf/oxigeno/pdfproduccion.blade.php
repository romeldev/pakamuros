<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles -->
    <title></title>
</head>

<body>
    <header>
        <table width="100%">
            <tr>
                <td width="120px" rowspan="3">
                    <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 120px; height: 60px;">
                </td>
                <td width="100%">
                    <div class="col-12 header title" style="float: center">
                        HOSPITAL GENERAL DE JAÉN
                    </div>
                </td>
            </tr>
            <tr>
                <td width="90%">
                    <div class="header sub-title">
                        GUÍA DE PRODUCCIÓN DE OXÍGENO
                    </div>
                </td>
            </tr>
            <tr>
                <td width="90%">
                    <div class="header sub-title">
                        Lote N° {{ str_pad($produccion->lote, 4, '0', STR_PAD_LEFT) }}
                    </div>
                </td>
            </tr>
        </table>
    </header>
    <footer>
        <div class="detalles-border-less">
            <div class="row">
                <div class="col-6" style="float: left;">
                    Generado por:
                    {{ Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno }}
                </div>
                <div class="col-6" style="float: left;">
                    Fecha y hora: {{ date('d-m-Y h:i A') }}
                </div>
            </div>
        </div>
    </footer>
    <div class="container">
        <div class="paciente">
            <div class="row">
                <div class="col-12" style="float: left;">
                    Responsable de planta: {{ $produccion->responsable_planta }}
                </div>
            </div>
            <div class="row">
                <div class="col-12" style="float: left;">
                    Químico farmaceútico responsable: {{ $produccion->quimico_responsable }}
                </div>
            </div>
            <div class="row">
                <div class="col-6" style="float: left;">
                    Fecha: {{ date('d-m-Y', strtotime($produccion->fecha)) }}
                </div>

                <div class="col-6" style="float: left;">
                    Total Producción: {{ $produccion->cantidad_llenado }} m<sup>3</sup>
                </div>
            </div>

        </div>

        <table class="col-12 examen pb-2 with-border">
            <thead class="with-border">
                <tr class="with-border">
                    <th class="with-border">TIPO</th>
                    <th class="with-border">SERIE</th>
                    <th class="with-border">CAPACIDAD CONTENEDOR</th>
                    <th class="with-border">REG. SANITARIO</th>
                    <th class="with-border">CANT. PRODUCIDA (m<sup>3</sup>)</th>
                </tr>
            </thead>
            <tbody class="with-border">
                @foreach ($produccion->movimientos as $movimiento)
                    <tr>
                        <td class="with-border">
                            {{ $movimiento->contenedor->tipo_contenedor->descripcion }}
                        </td>

                        <td class="with-border">
                            {{ $movimiento->contenedor->serie }}
                        </td>

                        <td class="with-border">
                            {{ $movimiento->contenedor->capacidad }} m<sup>3</sup>
                        </td>
                        <td class="with-border">
                            {{ $produccion->registro_sanitario }}</sup>
                        </td>

                        <td class="with-border">
                            {{ $movimiento->cantidad }} m<sup>3</sup>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>


</body>

</html>
<style type="text/css">
    @page {
        margin: 70px 25px;
    }

    header {
        position: fixed;
        top: -60px;
        left: 0px;
        right: 0px;
        height: 50px;
    }

    footer {
        position: fixed;
        bottom: -60px;
        left: 0px;
        right: 0px;
        height: 50px;
    }

    p {
        page-break-after: always;
    }

    p:last-child {
        page-break-after: never;
    }

    /*Owner*/

    body {
        font: 10pt Georgia, "Times New Roman", Times, serif;
        line-height: 1.3;
    }

    div.header {
        display: block;
        text-align: center;
        position: running(header);
        width: 100%;
    }

    .center {
        display: block;
        text-align: center;
    }

    div.title {
        font-weight: bold;
        font-size: 20px;
        text-align: center;
    }

    div.sub-title {
        font-weight: bold;
        text-align: center;
    }

    .container {
        padding-right: 15px;
        padding-left: 15px;
        margin-right: auto;
        margin-left: auto;
    }

    .paciente {
        padding: 10px 10px 10px 10px;
        border: 2px solid black;
        border-radius: 5px;
    }

    .detalles {
        padding: 10px 10px 10px 10px;
        border: 2px solid black;
        border-radius: 5px;

    }

    .detalles-border-less {
        padding: 10px 10px 10px 10px;

    }

    .examenes {}

    .examen {
        border: 1px solid black;
        padding-top: 10px
    }

    div.footer {
        display: block;
        text-align: center;
        position: running(footer);
        width: 100%;
    }

    /* Fix overflow of headers and content */
    body {
        padding-top: 50px;
    }

    table,
    th,
    td {}

    .with-border {
        border: 1px solid black;
        border-collapse: collapse;
    }

    th,
    td {
        padding-left: 10px;
        text-align: start;
    }

    .pb-2 {
        padding-bottom: 10px;
    }

    .border-less {
        border: none !important;
        border-color: white !important;
    }

    .custom-page-start {
        margin-top: 50px;
    }

    .col-12 {
        width: 100%;
    }

    .col-6 {
        width: 50%;
    }

    .col-5 {
        width: 41.666666%;
    }

    .col-4 {
        width: 33.33333%;
    }

    .col-3 {
        width: 25%;
    }

    .col-2 {
        width: 16.6666%;
    }

    .col-1 {
        width: 8.333333%;
    }

    /* Clear floats after the columns */
    .row:after {
        content: "";
        display: table;
        clear: both;
    }

    .red--text {
        color: red;
    }

    .indigo--text {
        color: blue;
    }

</style>
