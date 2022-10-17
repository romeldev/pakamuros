<html lang="es">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Scripts
    <script src="{{ asset('js/app.js') }}" defer></script>
    -->
    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style_pdf_print.css') }}" rel="stylesheet">
    <script>
        function subst() {
            var vars = {};
            var x = document.getElementsByClassName('odonto-row');
            var y = document.getElementsByClassName('svg-container');
            //set width of svg-container
            for (var i = 0; i < x.length; i++) {
                //y[i].style.width = x[0].clientWidth;
            }
        }
    </script>
</head>
@php
$evaluacion = needle($evaluacion);
$paciente = needle($evaluacion->paciente);
$dientesIniciales = $evaluacion->dientesIniciales;
$dientesActuales = $evaluacion->dientesActuales;
$riesgoCariesIni = needle($evaluacion->riesgo_caries_ini);
$riesgoCariesFin = needle($evaluacion->riesgo_caries_fin);
//dd($dientesIniciales, $odontograma);
@endphp

<body onload="subst()">
    <img id="watermark" src="{{ asset('img/hosp-svg.jpg') }}" />
    <table width="100%" class="mt-3">
        <tr>
            <td>
                <b>NOMBRES Y APELLIDOS:</b> {{ $evaluacion->paciente_text }}
            </td>
            <td>
                <b>EDAD:</b> {{ $evaluacion->edad_text }}
            </td>
            <td>
                <b>HC:</b> {{ $evaluacion->paciente_hc }}
            </td>
        </tr>
        <tr>
            <td>
                <b>FECHA NACIMIENTO:</b> {{ $paciente->FechaNacimientoText }}
            </td>
            <td>
                <b> {{ $paciente->tipoDocIdentidad }} : </b> {{ $paciente->NroDocumento }}
            </td>
            <td>
                <b>TELÉFONO:</b> {{ $paciente->Telefono }}
            </td>
        </tr>
        <tr>
            <td colspan="3">
                <b>ETAPA DE VIDA: </b> {{ $evaluacion->etapa_vida_text }}
            </td>
        </tr>
        @if ($evaluacion->etapa_vida_id == 5)
            <tr>
                <td>
                    <b>FECHA ESTIMADA PARTO: </b>{{ $evaluacion->fecha_estimada_parto }}
                </td>
                <td>
                    <b>CPN (N°): </b>{{ $evaluacion->cpn }}
                </td>
                <td>
                    <b>EDAD GESTACIONAL: </b>{{ $evaluacion->edad_gestacional }}
                </td>
            </tr>
        @endif
        <tr>
            <td colspan="3">
                <b>CIRUJANO DENTISTA: </b> {{ $evaluacion->especialista_text }}
            </td>
        </tr>
    </table>
    <table width="100%" class="mt-3">
        <thead>
            <tr>
                <th colspan="2" class="text-center border-none">EXAMEN ODONTOLÓGICO</th>
            </tr>
            <tr>
                <th width="50%" class="text-center border-none">
                    <span>ODONTOGRAMA INICIAL</span>
                </th>
                <th width="50%" class="text-center border-none">
                    <span>ODONTOGRAMA FINAL</span>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="pr-2">
                    @include('pdf.consulta_externa.odonto.components.odontograma', [
                        'odontograma' => $odontograma,
                        'dientes' => $dientesIniciales,
                    ])
                </td>
                <td class="px-2">
                    @include('pdf.consulta_externa.odonto.components.odontograma', [
                        'odontograma' => $odontograma,
                        'dientes' => $dientesActuales,
                    ])
                </td>
            </tr>

        </tbody>
    </table>
    <table width="45%" class="mt-3">
        <thead>
            <tr>
                <th>CARIADO</th>
                <th>PERDIDO</th>
                <th>OBTURADO</th>
                <th>INDICE CPOD/ceod</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-box">
                <td class="border-box text-center">0</td>
                <td class="border-box text-center">0</td>
                <td class="border-box text-center">0</td>
                <td class="border-box text-center">0</td>
            </tr>
        </tbody>
    </table>
    <table width="100%">
        <tr>
            <td class="text-center border-none" width="50%">
                <b>
                    RIESGO DE CARIES INICIAL
                </b>
            </td>
            <td class="text-center border-none">
                <b>
                    RIESGO DE CARIES FINAL
                </b>
            </td>
        </tr>
        <tr>
            <td>
                @include('pdf.consulta_externa.odonto.components.riesgoCaries', [
                    'riesgoCaries' => $riesgoCariesIni,
                ])
            </td>
            <td>
                @include('pdf.consulta_externa.odonto.components.riesgoCaries', [
                    'riesgoCaries' => $riesgoCariesFin,
                ])
            </td>
        </tr>
    </table>
    <div style="page-break-before: always;"></div>
    <img id="watermark" src="{{ asset('img/hosp-svg.jpg') }}" />
    <table width="100%" class="mt-3">
        <tr>
            <td>
                <b>NOMBRES Y APELLIDOS:</b> {{ $evaluacion->paciente_text }}
            </td>
            <td>
                <b>EDAD:</b> {{ $evaluacion->edad_text }}
            </td>
            <td>
                <b>HC:</b> {{ $evaluacion->paciente_hc }}
            </td>
        </tr>
        <tr>
            <td>
                <b>FECHA NACIMIENTO:</b> {{ $paciente->FechaNacimientoText }}
            </td>
            <td>
                <b> {{ $paciente->tipoDocIdentidad }} : </b> {{ $paciente->NroDocumento }}
            </td>
            <td>
                <b>TELÉFONO:</b> {{ $paciente->Telefono }}
            </td>
        </tr>
        <tr>
            <td colspan="3">
                <b>ETAPA DE VIDA: </b> {{ $evaluacion->etapa_vida_text }}
            </td>
        </tr>
        @if ($evaluacion->etapa_vida_id == 5)
            <tr>
                <td>
                    <b>FECHA ESTIMADA PARTO: </b>{{ $evaluacion->fecha_estimada_parto }}
                </td>
                <td>
                    <b>CPN (N°): </b>{{ $evaluacion->cpn }}
                </td>
                <td>
                    <b>EDAD GESTACIONAL: </b>{{ $evaluacion->edad_gestacional }}
                </td>
            </tr>
        @endif
        <tr>
            <td colspan="3">
                <b>CIRUJANO DENTISTA: </b> {{ $evaluacion->especialista_text }}
            </td>
        </tr>
    </table>
    <table width="100%" class="mt-3">
        <thead>
            <tr>
                <th colspan="2" class="text-center border-none">EXAMEN ODONTOLÓGICO</th>
            </tr>
            <tr>
                <th width="50%" class="text-center border-none">
                    <span>ODONTOGRAMA INICIAL</span>
                </th>
                <th width="50%" class="text-center border-none">
                    <span>ODONTOGRAMA FINAL</span>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="pr-2">
                    @include('pdf.consulta_externa.odonto.components.odontograma', [
                        'odontograma' => $odontograma,
                        'dientes' => $dientesIniciales,
                    ])
                </td>
                <td class="px-2">
                    @include('pdf.consulta_externa.odonto.components.odontograma', [
                        'odontograma' => $odontograma,
                        'dientes' => $dientesActuales,
                    ])
                </td>
            </tr>

        </tbody>
    </table>
    <table width="45%" class="mt-3">
        <thead>
            <tr>
                <th>CARIADO</th>
                <th>PERDIDO</th>
                <th>OBTURADO</th>
                <th>INDICE CPOD/ceod</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-box">
                <td class="border-box text-center">0</td>
                <td class="border-box text-center">0</td>
                <td class="border-box text-center">0</td>
                <td class="border-box text-center">0</td>
            </tr>
        </tbody>
    </table>
    <table width="100%">
        <tr>
            <td class="text-center border-none" width="50%">
                <b>
                    RIESGO DE CARIES INICIAL
                </b>
            </td>
            <td class="text-center border-none">
                <b>
                    RIESGO DE CARIES FINAL
                </b>
            </td>
        </tr>
        <tr>
            <td>
                @include('pdf.consulta_externa.odonto.components.riesgoCaries', [
                    'riesgoCaries' => $riesgoCariesIni,
                ])
            </td>
            <td>
                @include('pdf.consulta_externa.odonto.components.riesgoCaries', [
                    'riesgoCaries' => $riesgoCariesFin,
                ])
            </td>
        </tr>
    </table>
</body>

</html>
<style>
    body {
        background-color: white !important;
    }

    .odonto-row {
        display: -webkit-inline-box;
        /* wkhtmltopdf uses this one */
        display: flex;
        -webkit-box-pack: center;
        /* wkhtmltopdf uses this one */
        justify-content: center;
    }

    .odonto-row>div {
        -webkit-box-flex: 1;
        -webkit-flex: 1;
        flex: 1;
    }

    .odonto-row>div:last-child {
        margin-right: 0;
    }

    .odonto-col {
        display: -webkit-inline-box;
        /* wkhtmltopdf uses this one */
        display: flex;
        -webkit-box-orient: vertical;
        -webkit-box-direction: normal;
        -webkit-flex-direction: column;
        flex-direction: column;
        -webkit-box-pack: center;
        /* wkhtmltopdf uses this one */
        justify-content: center;
    }

    .odonto-table {
        display: table;
    }

    .odonto-table-row {
        display: table-row;
        height: 10px;
    }

    .odonto-table-col {
        display: table-cell;
    }

    svg {
        width: 40;
        height: 120;
    }


    .svg-200 {
        width: 200 !important;
    }

    .red--text {
        color: red !important
    }

    .blue--text {
        color: blue !important
    }

    /*CENTER IMAGE*/
    #watermark {
        position: fixed;
        top: 50%;
        left: 50%;
        width: 55rem;
        height: 30rem;
        margin-top: -20rem;
        margin-left: -28rem;
        z-index: -1000;
        opacity: 0.1;
    }
</style>
