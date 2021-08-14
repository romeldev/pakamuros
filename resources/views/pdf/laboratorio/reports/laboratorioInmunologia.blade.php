<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles -->
    <title></title>
</head>

<body>
    <watermarkimage src="{{ public_path('img/hosp-svg.jpg') }}" alpha="0.1" size="140,80" />
    <div class="container">
        @if ($records->count() > 0)
            @foreach ($records as $fecha => $servicios)
                <div class="title">FECHA: {{ $fecha }}</div>
                @foreach ($servicios as $servicio => $pacientes)
                    <div class="title">Servicio: {{ $servicio }}</div>
                    @foreach ($pacientes as $hc => $paciente)
                        @foreach ($paciente['Examenes'] as $examen => $pruebas)
                            <table class="full-width mt-10 mb-10 table-breaker">
                                <thead>
                                    <tr>
                                        <th style="border-style: none;font-weight: normal;" class="left"><strong> H.C.:
                                            </strong>{{ $hc }}</th>
                                        <th style="border-style: none;font-weight: normal;" class="left" colspan="2"><strong>Paciente:
                                            </strong>{{ $paciente['ApellidosNombres'] }}
                                        </th>
                                    </tr>
                                    <tr>
                                        <th style="border-style: none;font-weight: normal;" class="left"><strong> N° Doc. Ident.:
                                            </strong>{{ $paciente['NroDocumento'] }}
                                        </th>
                                        <th style="border-style: none;font-weight: normal;" class="left" colspan="2"><strong>Teléfono:
                                            </strong>{{ $paciente['Telefono'] }}
                                        </th>
                                    </tr>
                                    <tr class="border-box">
                                        <th class="border-box" width="33%">Examen</th>
                                        <th class="border-box" width="33%">Prueba</th>
                                        <th class="border-box" width="34%">Resultado</th>
                                    </tr>
                                </thead>
                                <tbody class="border-box">
                                    @foreach ($pruebas as $prueba)
                                        <tr class="border-box">
                                            <td class="border-box" style="font-size: 10px;">{{ $prueba['Examen'] }}
                                            </td>
                                            <td class="border-box" style="font-size: 10px;">{{ $prueba['Prueba'] }}
                                            </td>
                                            <td class="border-box" style="font-size: 10px;">
                                                {{ $prueba['Resultado'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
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
