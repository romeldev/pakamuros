<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles -->
    <title></title>
</head>

<body>
    @php
        $user = auth()->user();
        $canSeeConfidencial = $user->can('Ver examenes confidenciales (Laboratorio)');
    @endphp
    <div class="container">
        @if ($records->count() > 0)
            @foreach ($records as $fecha => $servicios)
                <div class="title">>FECHA: {{ $fecha }}</div>
                @foreach ($servicios as $servicio => $pacientes)
                    <div class="title pb-4">>>SERVICIO: {{ $servicio }}</div>
                    @foreach ($pacientes as $hc => $examenes)
                        @php
                            $paciente = $examenes[0];
                            $examenes = $examenes->sortByDesc('prioridad')->sortBy('IdExamen');
                            $examenes = $examenes->filter(function ($examen) {
                                return $examen->Pruebas->count() > 0 || strlen($examen->Comentarios) > 0;
                            });
                        @endphp
                        <div style="row">
                            <div class="column">
                                <strong>PACIENTE: </strong>{{ $paciente->Orden->ApellidosNombres }}
                            </div>
                            <div class="column">
                                <strong> N°ARCHIVO: </strong>{{ $paciente->Orden->NroHistoriaClinica }}
                            </div>
                        </div>
                        <div style="row">
                            <div class="column">
                                <strong>{{ optional($paciente->Orden->Paciente->TipoDocIdentidad)->Descripcion ?? 'DOC.IDENTIDAD' }}: </strong>{{ $paciente->Orden->NroDocumento }}
                            </div>
                            <div class="column">
                                <strong>TELÉFONO: </strong>{{ $paciente->Orden->Paciente->Telefono }}
                            </div>
                        </div>
                        @foreach ($examenes as $examen)
                            {{-- <div style="row" class="text-center mt-10">
                                <strong>{{ $examen->Descripcion }}</strong>
                            </div> --}}
                            @if ($examen->Plantilla->confidencial && !$canSeeConfidencial)
                                <table class="full-width mb-10 table-breaker">
                                    <tr class="confidencial">
                                        <td class="border-box" style="font-size: 10px;">
                                            <strong>RESULTADOS CONFIDENCIALES, NO TIENE PERMISOS PARA VER EXAMENES CONFIDENCIALES</strong>
                                        </td>
                                    </tr>
                                </table>
                            @else
                                <table class="full-width mb-10 table-breaker">
                                    <thead>
                                        <tr class="border-box examen">
                                            <th class="border-box" colspan="3">{{ $examen->Descripcion }}</th>
                                        </tr>
                                        <tr class="border-box">
                                            <th class="border-box" width="33%">Prueba</th>
                                            <th class="border-box" width="34%">Resultado</th>
                                            <th class="border-box" width="33%">Valor Ref.</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-box">
                                        @php
                                            $pruebas = $examen->Pruebas->sortBy('prioridad');
                                        @endphp
                                        @foreach ($pruebas as $key => $prueba)
                                            <tr class="border-box">
                                                <td class="border-box" style="font-size: 10px;">
                                                    {{ $prueba->Descripcion }}
                                                </td>
                                                <td class="border-box text-center" style="font-size: 10px;">
                                                    <strong>{{ $prueba->Resultado }}</strong>
                                                </td>
                                                <td class="border-box text-center" style="font-size: 10px;">
                                                    {{ $prueba->valorReferencialFormateado() }}
                                                </td>
                                            </tr>
                                        @endforeach
                                        @if (strlen($examen->Comentarios) > 0)
                                            <tr>
                                                <td class="border-box" colspan="3">
                                                    <strong>Comentarios:</strong>
                                                    {{ $examen->Comentarios }}
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            @endif
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach
        @else
            <table>
                <tbody class="border-box">
                    <tr class="border-box">
                        <td class="border-box" style="font-size: 10px;" colspan="3">
                            No se encontraron resultados con los parametros de busqueda ingresados</td>
                    </tr>
                </tbody>
            </table>
        @endif
    </div>

</body>

</html>
<style>
    .confidencial {
        background-color: #a9a8a8;
    }

    .examen {
        background-color: #bdd8ff;
    }

    .tbl-breaker {
        page-break-inside: auto !important;
        /*page-break-inside:auto;*/
    }
</style>
