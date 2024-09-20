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
                <div class="title">FECHA: {{ $fecha }}</div>
                @foreach ($servicios as $servicio => $pacientes)
                    <div class="title pb-4">Servicio: {{ $servicio }}</div>
                    @foreach ($pacientes as $hc => $examenes)
                        @php
                            $paciente = $examenes[0];
                            $examenes = $examenes->sortByDesc('prioridad')->sortBy('IdExamen');
                        @endphp
                        <div style="row">
                            <div class="column">
                                <strong>Paciente:
                                </strong>{{ $paciente->Orden->ApellidosNombres }}
                            </div>
                            <div class="column"><strong> N°Archivo:
                                </strong>{{ $paciente->Orden->NroHistoriaClinica }}
                            </div>
                        </div>
                        <div style="row">
                            <div class="column"><strong>
                                    Doc. Ident.:
                                </strong>{{ $paciente->Orden->NroDocumento }}
                            </div>
                            <div class="column"><strong> Teléfono:
                                </strong>{{ $paciente->Orden->Paciente->Telefono }}
                            </div>
                        </div>
                        @foreach ($examenes as $examen)
                            @if ($examen->Plantilla->confidencial && !$canSeeConfidencial)
                                <table class="full-width mt-10 mb-10 table-breaker">
                                    <tr class="confidencial">
                                        <td class="border-box" style="font-size: 10px;">
                                            <strong>RESULTADOS CONFIDENCIALES</strong>
                                        </td>
                                    </tr>
                                </table>
                            @else
                                <table class="full-width mt-10 mb-10 table-breaker">
                                    <thead>
                                        <tr class="border-box">
                                            <th class="border-box" width="33%">Examen</th>
                                            <th class="border-box" width="33%">Prueba</th>
                                            <th class="border-box" width="34%">Resultado</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-box">
                                        @php
                                            $pruebas = $examen->Pruebas->sortBy('prioridad');
                                        @endphp
                                        @foreach ($pruebas as $key => $prueba)
                                            <tr class="border-box">
                                                @if ($key === 0)
                                                    <td class="border-box text-center" style="font-size: 10px;"
                                                        rowspan="{{ $examen->Pruebas->count() }}">
                                                        {{ $examen->Descripcion }}
                                                    </td>
                                                @endif
                                                <td class="border-box" style="font-size: 10px;">
                                                    {{ $prueba->Descripcion }}
                                                </td>
                                                <td class="border-box text-center" style="font-size: 10px;">
                                                    <strong>{{ $prueba->Resultado }}</strong>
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
</style>
