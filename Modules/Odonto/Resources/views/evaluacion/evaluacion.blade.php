<html lang="es">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <link href="{{ asset('css/app.css') }}" rel="stylesheet"> --}}
    {!! cssInLine('css/app.css') !!}

    {{-- <link href="{{ asset('css/style_pdf_print.css') }}" rel="stylesheet"> --}}
    {!! cssInLine('css/style_pdf_print.css') !!}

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
    $resources = \Modules\Odonto\Http\Resources\EvaluacionShowResource::make($evaluacion)->response()->getData(true)[
        'data'
    ];
    $dientesIniciales = $resources['DientesIni'];
    $indiceHigiene = $resources['IndiceHigieneOralSimple'];
    // $resumenCondicionesDentales = $evaluacion->ResumenCondicionesDentales;
    // $countRecords = count($resumenCondicionesDentales);
    // $table1 = array_slice($resumenCondicionesDentales, 0, $countRecords / 2 + 0.5);
    // $table2 = array_slice($resumenCondicionesDentales, $countRecords / 2 + 0.5, $countRecords);
    // $condicionesSlice = [];
    // foreach ($table1 as $key => $value) {
    //     $temp[0] = $value;
    //     $temp[1] = isset($table2[$key]) ? $table2[$key] : [];
    //     $condicionesSlice[] = $temp;
    // }
@endphp

<body onload="subst()">
    {{-- <img id="watermark" src="{{ asset('img/hosp-svg.jpg') }}" /> --}}
    <img id="watermark" src="{{imgInLine('img/hosp-svg.jpg')}}" />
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
        <tr>
            <td>
                <b>CIRUJANO DENTISTA: </b> {{ $atencion->medicoIngreso->empleado->ApellidosNombres }}
            </td>
            <td colspan="2">
                <b>CUENTA: </b> {{ $evaluacion->cuenta_id }}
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
                    <div style="width: 86%">
                        @include('odonto::components.odontograma', [
                            'odontograma' => $odontograma,
                            'dientes' => $dientesIniciales,
                        ])
                    </div>
                </td>
            </tr>

        </tbody>
    </table>
    {{-- <table width="100%" class="mt-3">
        <thead>
            <tr>
                <th width="40%">CONDICIÓN</th>
                <th width="10%">CANTIDAD</th>
                <th width="40%">CONDICIÓN</th>
                <th width="10%">CANTIDAD</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($condicionesSlice as $condicion)
                <tr class="border-box">
                    <td>{{ $condicion[0]['condicion']['nombre'] }}</td>
                    <td class="text-center">{{ $condicion[0]['cantidad'] }}</td>
                    <td style="border-left: 1px solid black;">
                        {{ isset($condicion[1]['condicion']) ? $condicion[1]['condicion']['nombre'] : '' }}</td>
                    <td class="text-center">{{ isset($condicion[1]['condicion']) ? $condicion[1]['cantidad'] : '' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table> --}}
    <table width="45%" class="mt-3">
        <thead>
            <tr>
                <th>CARIADO</th>
                <th>PERDIDO</th>
                <th>POR EXTRAER</th>
                <th>OBTURADO</th>
                <th>TIPO OCLUSIÓN</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-box">
                <td class="border-box text-center">{{ $evaluacion->cariados }}</td>
                <td class="border-box text-center">{{ $evaluacion->perdidos }}</td>
                <td class="border-box text-center">{{ $evaluacion->extraer }}</td>
                <td class="border-box text-center">{{ $evaluacion->obturados }}</td>
                <td class="border-box text-center">{{ $evaluacion->oclusion->nombre }}</td>
            </tr>
        </tbody>
    </table>
    <table width="45%">
        <tr>
            <td>
                @include('odonto::components.riesgoCaries', [
                    'evaluacion' => $evaluacion,
                    'indices' => $resources['IndiceHigieneOralSimple'],
                ])
            </td>
        </tr>
    </table>
    <div>
        <span><strong>Observaciones: </strong>{{ $evaluacion->observaciones }}</span>
    </div>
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
        width: 65% !important;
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
        width: 100;
        height: 150;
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
