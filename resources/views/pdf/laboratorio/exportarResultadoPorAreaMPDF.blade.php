<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles -->
    <title></title>
</head>

<body>
    <htmlpageheader name="page-header">
        <table width="100%">
            <tr>
                <td width="120px" rowspan="3">
                    <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 120px; height: 60px;">
                </td>
                <td width="100%" align="center" class="myfixed">
                    <div class="header title">
                        HOSPITAL GENERAL DE JAÉN
                    </div>
                </td>
            </tr>
            <tr>
                <td width="100%" align="center">
                    <div class="header sub-title">
                        Laboratorio Clinico
                    </div>
                </td>
            </tr>
            <tr>
                <td width="100%" align="center">
                    <div class="header sub-title">
                        Orden N° {{ $orden->IdOrdenLaboratorio }}
                    </div>
                </td>
            </tr>
        </table>
    </htmlpageheader>
    <div class="container">
        <div class="paciente">
            <div class="row">
                <div class="col-6" style="float: left; opacity:1;">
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
                <div class="col-6" style="float: left;">
                    Fecha de registro: {{ date('d-m-Y h:i A', strtotime($orden->FechaCreacion)) }}
                </div>
                <div class="col-6" style="float: left;">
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
        @foreach ($items as $key => $examenes)
            <table class="col-12 examen pb-2" style="border: none!important;">
                <thead>
                    <tr>
                        <th colspan="4">
                            <div class="title-2">{{ $key }}</div>
                        </th>
                    </tr>
                </thead>
            </table>
            @foreach ($examenes as $examen)
                <table class="col-12 examen pb-2 with-border" style="page-break-inside:avoid;">
                    <thead class="with-border">
                        <tr class="with-border">
                            <th colspan="4" class="with-border">
                                <div class="title">{{ $examen->Descripcion }}</div>
                            </th>
                        </tr>
                        @if ($examen->HoraTomaPrueba != null && $examen->FechaTomaPrueba != null)
                            <tr class="with-border">
                                <th colspan="4" class="with-border">
                                    <div>Fecha y hora de toma de prueba:
                                        {{ $examen->FechaTomaPrueba . '  ' . date('h:i A', strtotime($examen->HoraTomaPrueba)) }}
                                    </div>
                                </th>
                            </tr>
                        @endif
                        @if ($examen->TipoMuestra)
                            <tr class="with-border">
                                <th colspan="4" class="with-border">
                                    <div>Tipo de muestra:
                                        {{ $examen->TipoMuestra }}
                                    </div>
                                </th>
                            </tr>
                        @endif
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
                                Comentarios:
                            </td>
                            <td colspan="3" class="with-border wrap">
                                {{ $examen->Comentarios }}
                            </td>
                        </tr>
                        @if ($examen->empleadoValido != null)
                            <tr class="with-border">
                                <th colspan="2" class="with-border">
                                    <div>
                                        {{ 'VALIDADO POR: ' . $examen->empleadoValido->ApellidoPaterno . ' ' . $examen->empleadoValido->ApellidoMaterno . ' ' . $examen->empleadoValido->Nombres }}
                                    </div>
                                </th>
                                <th colspan="2" class="with-border">
                                    @if ($examen->HoraValidacion != null)
                                        <div>
                                            {{ 'Fecha y hora de validación: ' . $examen->FechaValidacion . ' ' . date('h:i A', strtotime($examen->HoraValidacion)) }}
                                        </div>
                                    @endif
                                </th>
                            </tr>
                        @endif
                    </tbody>
                </table>
            @endforeach
        @endforeach

    </div>
    <htmlpagefooter name="page-footer">
        <div class="detalles-border-less">
            <div class="row">
                <div class="col-6" style="float: left;">
                    Generado por:
                    {{ Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno }}
                </div>
                <div class="col-6" style="float: left;">
                    Fecha y hora de impresion: {{ date('d-m-Y h:i A') }}
                </div>
            </div>
        </div>
        <div>
            Página {PAGENO} de {nbpg}
        </div>
    </htmlpagefooter>

</body>

</html>
<style type="text/css">
    @page {
        margin: 70px 25px;
        header: page-header;
        footer: page-footer;
    }

    .center {
        align: "center";
    }
    .header{
        display: block;
        text-align: center;
        width: 100%;
    }
    .title{
        font-weight: bold;
        font-size: 20px;
        text-align: center;
    }
    .myfixed {
    position: absolute;
    overflow: hidden;
    left: 0;
    right: 0;
    width: 100vw;   /* you must specify a width */
    margin-top: auto;
    margin-bottom: auto;
    margin-left: auto;
    margin-right: auto;
    border: 1px solid #000088;
    background-color: #EEDDFF;
}

.level1 {
        box-decoration-break: slice;
    }

    .level2 {
        box-decoration-break: clone;
    }

    .level3 {
        box-decoration-break: clone;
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

    div.title-2 {
        font-weight: bold;
        font-size: 25px;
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
