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
        margin-top: 1.7cm;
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
        margin-top: 1.8cm;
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
        page-break-inside: avoid;
        /*page-break-inside:auto;*/
    }
    .table-unbreaker {
        page-break-inside: auto;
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
                <td width="120px" rowspan="3">
                    {{-- <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 120px; height: 60px;"> --}}
                    <img src="{{ $logoHospital }}" alt="" style="width: 160px; height: 60px;">
                </td>
                <td width="100%">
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
        <div class="paciente">
            <div class="row">
                <div class="col-6" style="float: left;">
                    Paciente: {{ $orden->ApellidosNombres }}
                </div>
                <div class="col-3" style="float: left;">
                    @if ($orden->IdPaciente != 0)
                        Edad: {{ $orden->Edad }}
                    @endif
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
                    Servicio: {{ $orden->DescripcionServicio }}
                </div>
            </div>
        </div>
    </header>
    <footer>
        <div class="detalles-border-less">
            <div class="row">
                <div class="col-6" style="float: left;">
                    @if ($user != null)
                    Registrado por:
                        {{ $user->Nombres . ' ' . $user->ApellidoPaterno . ' ' . $user->ApellidoMaterno }}
                    @endif
                </div>
                <div class="col-6" style="float: left;">
                    @if ($user != null)
                        Fecha y hora de registro: {{ date('d-m-Y h:i A', strtotime($user->FechaCreacion)) }}
                    @endif
                </div>
            </div>
            <div class="info_footer">
                Página <span class="pagenum"></span>
            </div>
        </div>
    </footer>
    <div id="watermark"><img src="{{ public_path('img/hosp-svg.jpg') }}" height="100%" width="100%"></div>
    <div class="container">
        @php
            $num = 0;
            $area = null;
        @endphp
        @foreach ($items as $key => $examenes)
            @foreach ($examenes as $examen)
                @php
                    if ($area === $key) {
                        $num++;
                    } else {
                        $num = 0;
                    }
                    if ($area === null) {
                        $area = $key;
                    } elseif ($area != $key) {
                        $area = $key;
                    }
                @endphp
                <table class="col-12 examen pb-2 with-border table-breaker">
                    <thead class="with-border">
                        @if ($num === 0)
                            <tr style="border: none!important;">
                                <th colspan="4">
                                    <div class="title-2">{{ $key }}</div>
                                </th>
                            </tr>
                        @endif
                        @if ($examen->child)
                        <tr class="with-border">
                            <th colspan="4" class="with-border">
                                <div class="title">{{ $examen->Descripcion }}</div>
                            </th>
                        </tr>
                        @else
                        <tr class="with-border">
                            <th colspan="4" class="with-border">
                                <div class="title-3">{{ $examen->Descripcion }}</div>
                            </th>
                        </tr>
                        @endif
                        @if ($examen->HoraTomaPrueba != null && $examen->FechaTomaPrueba != null && $examen->child)
                            <tr class="with-border">
                                <th colspan="4" class="with-border">
                                    <div>Fecha y hora de toma de prueba:
                                        {{ $examen->FechaTomaPrueba . '  ' . date('h:i A', strtotime($examen->HoraTomaPrueba)) }}
                                    </div>
                                </th>
                            </tr>
                        @endif
                        @if ($examen->TipoMuestra && $examen->child)
                            <tr class="with-border">
                                <th colspan="4" class="with-border">
                                    <div>Tipo de muestra:
                                        {{ $examen->TipoMuestra }}
                                    </div>
                                </th>
                            </tr>
                        @endif
                        @if ($examen->child)
                            <tr class="with-border">
                                <th class="with-border" width="25%">Descripción</th>
                                <th class="with-border">Resultado</th>
                                <th class="with-border">Medida</th>
                                <th class="with-border">Valor Ref.</th>
                            </tr>
                        @endif
                    </thead>
                    @if ($examen->child)
                        <tbody class="with-border">
                            @foreach ($examen->pruebas as $prueba)
                                <tr class="{{ $prueba->validarResultado() }} with-border">
                                    <td class="with-border">{{ $prueba->Descripcion }}</td>
                                    <td class="with-border">{{ $prueba->Resultado }}</td>
                                    <td class="with-border">{{ $prueba->Medida }}</td>
                                    <td class="with-border">{{ $prueba->valorReferencialFormateado() }}</td>
                                </tr>
                            @endforeach
                            @if ($examen->child)
                                <tr class="with-border">
                                    <td class="with-border">
                                        Interpretación/Comentarios:
                                    </td>
                                    <td colspan="3" class="with-border wrap">
                                        {{ $examen->Comentarios }}
                                    </td>
                                </tr>
                            @endif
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
                    @else
                    @php
                        $subExamenes = $examen->subexamenes->reverse();
                    @endphp
                        @foreach ($subExamenes as $subexamen)
                        <table class="col-12 examen pb-2 with-border table-unbreaker">
                            <thead class="with-border">
                                <tr class="with-border">
                                    <th colspan="4" class="with-border">
                                        <div class="title">{{ $subexamen->Descripcion }}</div>
                                    </th>
                                </tr>
                                @if ($subexamen->HoraTomaPrueba != null && $subexamen->FechaTomaPrueba != null && $subexamen->child)
                                    <tr class="with-border">
                                        <th colspan="4" class="with-border">
                                            <div>Fecha y hora de toma de prueba:
                                                {{ $subexamen->FechaTomaPrueba . '  ' . date('h:i A', strtotime($subexamen->HoraTomaPrueba)) }}
                                            </div>
                                        </th>
                                    </tr>
                                @endif
                                @if ($subexamen->TipoMuestra && $subexamen->child)
                                    <tr class="with-border">
                                        <th colspan="4" class="with-border">
                                            <div>Tipo de muestra:
                                                {{ $subexamen->TipoMuestra }}
                                            </div>
                                        </th>
                                    </tr>
                                @endif
                                @if ($subexamen->child)
                                    <tr class="with-border">
                                        <th class="with-border" width="25%">Descripción</th>
                                        <th class="with-border">Resultado</th>
                                        <th class="with-border">Medida</th>
                                        <th class="with-border">Valor Ref.</th>
                                    </tr>
                                @endif
                            </thead>
                            <tbody class="with-border">
                                @foreach ($subexamen->pruebas as $prueba)
                                    <tr class="{{ $prueba->validarResultado() }} with-border">
                                        <td class="with-border">{{ $prueba->Descripcion }}</td>
                                        <td class="with-border">{{ $prueba->Resultado }}</td>
                                        <td class="with-border">{{ $prueba->Medida }}</td>
                                        <td class="with-border">{{ $prueba->valorReferencialFormateado() }}</td>
                                    </tr>
                                @endforeach
                                @if ($subexamen->child)
                                    <tr class="with-border">
                                        <td class="with-border">
                                            Interpretación/Comentarios:
                                        </td>
                                        <td colspan="3" class="with-border wrap">
                                            {{ $subexamen->Comentarios }}
                                        </td>
                                    </tr>
                                @endif
                                @if ($subexamen->empleadoValido != null)
                                    <tr class="with-border">
                                        <th colspan="2" class="with-border">
                                            <div>
                                                {{ 'VALIDADO POR: ' . $subexamen->empleadoValido->ApellidoPaterno . ' ' . $subexamen->empleadoValido->ApellidoMaterno . ' ' . $subexamen->empleadoValido->Nombres }}
                                            </div>
                                        </th>
                                        <th colspan="2" class="with-border">
                                            @if ($subexamen->HoraValidacion != null)
                                                <div>
                                                    {{ 'Fecha y hora de validación: ' . $subexamen->FechaValidacion . ' ' . date('h:i A', strtotime($subexamen->HoraValidacion)) }}
                                                </div>
                                            @endif
                                        </th>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        @endforeach
                    @endif
                </table>
            @endforeach
        @endforeach

    </div>

</body>

</html>
