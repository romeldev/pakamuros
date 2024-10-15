<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles -->
    <title></title>
</head>


<style type="text/css">
    @page {
        margin-top: 2cm;
        margin-bottom: 2cm;
    }

    #watermark {
        position: fixed;
        top: 50%;
        left: 45%;
        /* bring your own prefixes */
        transform: translate(-50%, -50%);
        width: 600px;
        height: 400px;
        opacity: .1;
    }

    header {
        position: fixed;
        top: -70px;
        left: 0px;
        right: 0px;
        height: 200px;
    }

    footer {
        position: fixed;
        bottom: -60px;
        left: 0px;
        right: 0px;
        height: 50px;
    }

    body {
        font: 10pt Georgia, "Times New Roman", Times, serif;
        line-height: 1.3;
        margin-top: 1cm;
    }

    .pagenum:before {
        content: counter(page);

    }

    .info_footer {
        position: fixed;
        left: 80%;
        top: 90%;
        /* bring your own prefixes */
        font-weight: bold;
        font-size: 20px;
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

    p {
        page-break-after: always;
    }

    p:last-child {
        page-break-after: never;
    }

    .table-breaker {
        page-break-inside: auto;
        /*page-break-inside:auto;*/
    }

    .table-unbreaker {
        page-break-inside: avoid;
        /*page-break-inside:auto;*/
    }

    /*Owner*/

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
        background-color: #d0d0d0;
    }

    div.title-3 {
        font-weight: bold;
        font-size: 25px;
        text-align: center;
        background-color: #EEEEEE;
    }

    div.sub-title {
        font-weight: bold;
        text-align: center;
        font-size: 15px;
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
    .with-border {
        border: 1px solid black;
        border-collapse: collapse;
    }

    th,
    td {
        padding-left: 10px;
        text-align: start;
        font-size: 10px;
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

<body>
    <header>
        <table width="100%">
            <tr>
                <td width="120px" rowspan="3">
                    <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 120px; height: 60px;">
                </td>
                <td width="100%">
                    <div class="col-12 header title" style="float: center;">
                        HOSPITAL GENERAL DE JAÉN
                    </div>
                </td>
            </tr>
            <tr>
                <td width="90%">
                    <div class="header sub-title">
                        Reporte de citas solicitadas
                    </div>
                </td>
            </tr>
            <tr>
                <td width="90%">
                    <div class="header sub-title">

                    </div>
                </td>
            </tr>
        </table>
    </header>
    <footer>
        <div class="detalles-border-less">
            <div class="info_footer">
                Página <span class="pagenum"></span>
            </div>
        </div>
    </footer>
    <div id="watermark"><img src="{{ public_path('img/hosp-svg.jpg') }}" height="100%" width="100%"></div>
    <div class="container">
        <table class="col-12 examen pb-2 with-border table-breaker">
            <thead class="with-border">
                <tr class="with-border">
                    <th class="with-border" width="13%">Fecha</th>
                    <th class="with-border" width="7%">H.Inicio</th>
                    <th class="with-border" width="7%">N° H.C.</th>
                    <th class="with-border">Apell. y Nomb.</th>
                    <th class="with-border" width="10%">Teléfono</th>
                    <th class="with-border">Consultorio</th>
                    <th class="with-border">Médico</th>
                </tr>
            </thead>
            <tbody class="with-border">
                @foreach ($historias as $hc)
                    <tr class="with-border">
                        <td class="with-border">{{ date('Y-m-d', strtotime($hc->Fecha ))}}</td>
                        <td class="with-border">{{ $hc->HoraInicio }}</td>
                        <td class="with-border">{{ $hc->NroHistoriaClinica }}</td>
                        <td class="with-border">{{ $hc->ApellidoPaterno ." ". $hc->ApellidoMaterno." ". $hc->PrimerNombre." ". $hc->SegundoNombre}}</td>
                        <td class="with-border">{{ $hc->Telefono}}</td>
                        <td class="with-border">{{ $hc->Servicio}}</td>
                        <td class="with-border">{{ $hc->Doctor}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>

</html>
