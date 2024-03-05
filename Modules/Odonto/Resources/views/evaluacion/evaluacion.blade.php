<html lang="es">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style_pdf_print.css') }}" rel="stylesheet">
    <script>
        function subst() {
            var vars = {};
            var x = document.getElementsByClassName('odonto-row');
            var y = document.getElementsByClassName('svg-container');
        }
    </script>
</head>
@php
    $odontograma = \Modules\Odonto\Models\Odontograma::first();
    $atencion = $evaluacion->atencion;
    $paciente = $atencion->paciente;
    $resources = \Modules\Odonto\Http\Resources\EvaluacionShowResource::make($evaluacion)->response()->getData(true)['data'];
    $dientesIniciales = $resources['DientesIni'];
    $indiceHigiene = $resources['IndiceHigieneOralSimple'];

@endphp

<body onload="subst()">
    <img id="watermark" src="{{ asset('img/hosp-svg.jpg') }}" />
    <table width="100%" class="mt-3">
        <tr>
            <td>
                <b>NOMBRES Y APELLIDOS:</b> {{ $paciente->ApellidosNombres }}
            </td>
            <td>
                <b>EDAD:</b> {{ $paciente->EdadText }}
            </td>
            <td>
                <b>HC:</b> {{ $paciente->NroDocumento }}
            </td>
        </tr>
        <tr>
            <td>
                <b>FECHA NACIMIENTO:</b> {{ $paciente->FechaNacimiento->format('d-m-Y') }}
            </td>
            <td>
                <b> {{ $paciente->docIdentidad->Descripcion }} : </b> {{ $paciente->NroDocumento }}
            </td>
            <td>
                <b>TELÉFONO:</b> {{ $paciente->Telefono }}
            </td>
        </tr>
        {{-- <tr>
            <td colspan="3">
                <b>ETAPA DE VIDA: </b> {{ $evaluacion->etapa_vida_text }}
            </td>
        </tr> --}}
        {{-- @if ($evaluacion->etapa_vida_id == 5)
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
        @endif --}}
        <tr>
            <td colspan="3">
                <b>CIRUJANO DENTISTA: </b> {{ $atencion->medicoIngreso->empleado->ApellidosNombres }}
            </td>
        </tr>
    </table>
    <table width="100%" class="mt-3">
        <thead>
            <tr>
                <th class="text-center border-none">EVALUACIÓN ODONTOLÓGICA</th>
            </tr>
            <tr>
                <th class="text-center border-none">
                    <span>ODONTOGRAMA</span>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">
                    <div style="width: 80%; padding-left: 10rem">
                        @include('odonto::components.odontograma', [
                            'odontograma' => $odontograma,
                            'dientes' => $dientesIniciales,
                        ])
                    </div>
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
                <td class="border-box text-center">{{ $evaluacion->cariados }}</td>
                <td class="border-box text-center">{{ $evaluacion->perdidos }}</td>
                <td class="border-box text-center">{{ $evaluacion->obturados }}</td>
                <td class="border-box text-center">{{ $evaluacion->cpod_ceod }}</td>
            </tr>
        </tbody>
    </table>
    <table width="70%">
        <tr>
            <td class="text-center border-none">
                <b>
                    RIESGO DE CARIES
                </b>
            </td>
        </tr>
        <tr>
            <td>
                @include('odonto::components.riesgoCaries', [
                    'evaluacion' => $evaluacion,
                    'indices' => $resources['IndiceHigieneOralSimple']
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

    .center-content {
        display: -webkit-inline-box;
        /* wkhtmltopdf uses this one */
        display: flex;
        -webkit-box-pack: center;
        /* wkhtmltopdf uses this one */
        justify-content: center;
    }

    .odonto-row {
        display: -webkit-inline-box;
        /* wkhtmltopdf uses this one */
        display: flex;
        -webkit-box-pack: center;
        /* wkhtmltopdf uses this one */
        justify-content: center;
        width: 100%;
    }

    .odonto-row-center {
        width: 70% !important;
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
        width: 80;
        height: 200;
    }


    .svg-200 {
        width: 200 !important;
    }

    .red--text {
        color: rgb(255, 0, 200) !important
    }

    .blue--text {
        color: blue !important
    }

    .text-center {
        text-align: center !important;
    }

    .diente-with-center {
        width: 10px !important;
    }

    /* .diente-with {
        width: 100!important;
    } */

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
