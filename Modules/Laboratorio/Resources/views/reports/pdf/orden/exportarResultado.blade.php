<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles -->
    <title></title>
</head>

@php
($headerPage = \App\Helpers\PDFHelper::getDatosEncabezadoPdf());
$datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
        $getValue = function($codigo) use($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };

        $nombre =  $getValue('NOMBRE');
        $ruc =  $getValue('RUC_EESS');
        $direccion =  $getValue('DIRECCION');
        $telefono =  $getValue('TELEFONO');
        $logoHospital = logoHospital('base64');

@endphp

<body>
    <header>
        <table width="100%">
            <tr>
                <td width="10%" rowspan="3">
                    {{-- <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 60px; height: 60px;"> --}}
                    <img src="{{ $logoHospital }}" alt="" style="width: 160px; height: 60px;">

                </td>
                <td width="90%">
                    <div class="col-12 header title" style="float: center;">
                        {{-- HOSPITAL GENERAL DE JAÉN --}}
                        <strong class="title">{{ $headerPage->nombre_establecimiento }}</strong> <br>
                        <span class="">RUC: {{ $headerPage->ruc }}</span> <br>
                        {{-- <span class="">{{ $headerPage->direccion }}</span> <br> --}}
                        <span class="single-line;" style="white-space: nowrap;  margin-left: -55px;">{{ $headerPage->direccion }}</span> <br>
                    </div>
                </td>
            </tr>
            <tr>
                <td width="90%">
                    <div class="header sub-title">
                        Laboratorio Clinico
                    </div>
                </td>
            </tr>
            <tr>
                <td width="90%">
                    <div class="header sub-title">
                        Orden N° {{ $orden->IdOrdenLaboratorio }}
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
                <div class="col-6" style="float: left;">
                    Paciente: {{ $orden->ApellidosNombres }}
                </div>
                <div class="col-3" style="float: left;">
                    Edad: {{ $orden->Edad }}
                </div>
                <div class="col-3" style="float: left;">
                    Sexo: {{ $orden->Sexo }}
                </div>
            </div>
            <div class="row">
                <div class="col-3" style="float: left;">
                    Fecha: {{ date('d-m-Y', strtotime($orden->FechaCreacion)) }}
                </div>
                <div class="col-9" style="float: left;">
                    <!--Dr: {{ preg_replace('/[- ]+[0-9]+/', '', $orden->DescripcionMedicoTratante) }}-->
                </div>
            </div>
            <div class="row">
                <div class="col-6" style="float: left;">
                    Servicio: {{ $orden->DescripcionServicio }}
                </div>
                <div class="col-4" style="float: left;">
                    Cama: {{ $orden->Cama }}
                </div>
            </div>
        </div>
        @foreach ($orden->examenes as $examen)
            <table class="col-12 examen pb-2 with-border">
                <thead class="with-border">
                    <tr class="with-border">
                        <th colspan="4" class="with-border">
                            <div class="title">{{ $examen->Descripcion }}</div>
                        </th>
                    </tr>
                </thead>
                <thead class="with-border">
                    <tr class="with-border">
                        <th class="with-border" width="25%">Descripción</th>
                        <th class="with-border">Resultado</th>
                        <th class="with-border">Medida</th>
                        <th class="with-border">Valor Ref.</th>
                    </tr>
                </thead>
                <tbody class="with-border">
                    @foreach ($examen->pruebas as $prueba)
                        <tr class="{{ $prueba->validarResultado() }} with-border">
                            <td class="with-border">{{ $prueba->Descripcion }}</td>
                            <td class="with-border">{{ $prueba->Resultado }}</td>
                            <td class="with-border">{{ $prueba->Medida }}</td>
                            <td class="with-border">{{ $prueba->valorReferencialFormateado() }}</td>
                        </tr>
                    @endforeach
                    <tr class="with-border">
                        <td class="with-border">
                            Interpretación/Comentarios:
                        </td>
                        <td colspan="3" class="with-border wrap">
                            {{$examen->Comentarios}}
                        </td>
                    </tr>
                </tbody>
            </table>
        @endforeach

    </div>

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
    p { page-break-after: always; }
    p:last-child { page-break-after: never; }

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
