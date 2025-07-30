{{-- @foreach ($recetaData as $receta)
    @foreach ($receta->cabecerasReceta as $cabecera)

        @php
            $medicamentos = [];
            $maxDosis = 0;
        @endphp
        @foreach ($cabecera->detalles as $detalle)
            @foreach ($detalle->detallesDosis as $dosis)
                @php
                    $nombreMedicamento = $dosis->item->Nombre ?? 'No especificado';
                   $via = $dosis->via->Descripcion ?? 'No especificado';
                    $hora = \Carbon\Carbon::parse($dosis->HoraRegistro)->format('H:i');

                    if (isset($medicamentos[$nombreMedicamento])) {
                        $medicamentos[$nombreMedicamento]['dosis'][] = [
                            'valor' => $dosis->Dosis,
                            'hora' => $hora,
                        ];
                    } else {
                        $medicamentos[$nombreMedicamento] = [
                            'nombre' => $nombreMedicamento,
                            'via' => $via,
                            'dosis' => [[
                                'valor' => $dosis->Dosis,
                                'hora' => $hora,
                            ]],
                        ];
                    }

                    $countDosis = count($medicamentos[$nombreMedicamento]['dosis']);
                    if ($countDosis > $maxDosis) {
                        $maxDosis = $countDosis;
                    }
                @endphp
            @endforeach
        @endforeach

        @php
            $maxDosis = min($maxDosis, 23);
        @endphp
        <table class="table table-bordered" style="margin-bottom: 30px;">
            <thead>
                <tr style="background-color: #007bff; color: white;">
                    <th colspan="{{ 17 + $maxDosis }}">MEDICAMENTOS SUMINISTRADOS (RECETA ID: {{ $cabecera->IdReceta }})</th>
                </tr>
                <tr>
                    <th colspan="14">Medicamento</th>
                    <th colspan="3">Vía</th>
                    @for ($i = 1; $i <= $maxDosis; $i++)
                        <th>Dosis {{ $i }}</th>
                    @endfor
                </tr>
            </thead>

            <tbody>
                @foreach ($medicamentos as $medicamento)
                    <tr>
                        <td colspan="14">{{ $medicamento['nombre'] }}</td>
                        <td colspan="3">{{ $medicamento['via'] }}</td>
                        @for ($i = 0; $i < $maxDosis; $i++)
                            <td>{{ $medicamento['dosis'][$i]['valor'] ?? '' }}</td>
                        @endfor
                    </tr>
                    <tr>
                        <td colspan="17"></td>
                        @for ($i = 0; $i < $maxDosis; $i++)
                            <td>{{ $medicamento['dosis'][$i]['hora'] ?? '' }}</td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endforeach
@endforeach --}}
@php
    $medicamentosGlobal = [];
    $maxTotalDosis = 0;
@endphp

{{-- Recolectar todos los medicamentos y dosis en una estructura común --}}
@foreach ($recetaData as $receta)
    @foreach ($receta->cabecerasReceta as $cabecera)
        @foreach ($cabecera->detalles as $detalle)
            @foreach ($detalle->detallesDosis as $dosis)
                @php
                    $nombreMedicamento = $dosis->item->Nombre ?? 'No especificado';
                    $via = $dosis->via->Descripcion ?? 'No especificado';
                    $hora = \Carbon\Carbon::parse($dosis->HoraRegistro)->format('H:i');
                    $idReceta = $cabecera->IdReceta;

                    $clave = $idReceta . '|' . $nombreMedicamento;

                    if (!isset($medicamentosGlobal[$clave])) {
                        $medicamentosGlobal[$clave] = [
                            'idReceta' => $idReceta,
                            'nombre' => $nombreMedicamento,
                            'via' => $via,
                            'dosis' => [],
                        ];
                    }

                    $medicamentosGlobal[$clave]['dosis'][] = [
                        'valor' => $dosis->Dosis,
                        'hora' => $hora,
                    ];

                    $numDosis = count($medicamentosGlobal[$clave]['dosis']);
                    if ($numDosis > $maxTotalDosis) {
                        $maxTotalDosis = $numDosis;
                    }
                @endphp
            @endforeach
        @endforeach
    @endforeach
@endforeach

@php
    $bloqueMaximo = 20;
    $numBloques = ceil($maxTotalDosis / $bloqueMaximo);
@endphp

{{-- Imprimir una tabla por bloque de 20 dosis --}}
@for ($bloque = 0; $bloque < $numBloques; $bloque++)
    @php
        $inicio = $bloque * $bloqueMaximo;
    @endphp

    <table class="table table-bordered" style="margin-bottom: 30px;">
        <thead>
            <tr style="background-color: #007bff; color: white;">
                <th colspan="{{ 17 + $bloqueMaximo }}">MEDICAMENTOS SUMINISTRADOS – BLOQUE {{ $bloque + 1 }}</th>
            </tr>
            <tr>
                @php
                    $fechaRegistro = null;
                    $horaInicio = null;
                    $horaFin = null;
                    $horasDelBloque = [];
                    $todasLasHoras = [];

                    foreach ($medicamentosGlobal as $medicamento) {
                        // Dosis del bloque actual
                        $dosisBloque = array_slice($medicamento['dosis'], $inicio, $bloqueMaximo);
                        foreach ($dosisBloque as $dosis) {
                            $horasDelBloque[] = $dosis['hora'];
                        }

                        // Todas las dosis (para la hora fin total)
                        foreach ($medicamento['dosis'] as $dosis) {
                            $todasLasHoras[] = $dosis['hora'];
                        }
                    }

                    if (count($horasDelBloque) > 0) {
                        sort($horasDelBloque); // ordenar para obtener la primera del bloque
                        $horaInicio = $horasDelBloque[0];
                        $fechaRegistro = \Carbon\Carbon::parse($horaInicio)->format('d/m/Y');
                    }

                    if (count($todasLasHoras) > 0) {
                        sort($todasLasHoras);
                        $horaFin = end($todasLasHoras); // última dosis de todas
                    }

                    $totalCols = 17 + $bloqueMaximo;
                    $colFecha = round($totalCols * 0.5);
                    $colHoraInicio = round($totalCols * 0.25);
                    $colHoraFin = $totalCols - $colFecha - $colHoraInicio; // para completar 100%
                @endphp
                <td colspan="{{ $colFecha }}">Fecha Registro: {{ $fechaRegistro ?? 'No disponible' }}</td>
                <td colspan="{{ $colHoraInicio }}">Hora Inicio: {{ $horaInicio ?? 'No disponible' }}</td>
                <td colspan="{{ $colHoraFin }}">Hora Fin: {{ $horaFin ?? 'No disponible' }}</td>
            </tr>


            <tr>
                <td colspan="2">ID Receta</td>
                <td colspan="12">Medicamento</td>
                <td colspan="3">Vía</td>
                @for ($i = 1; $i <= $bloqueMaximo; $i++)
                    <td>Dosis {{ $i + $inicio }}</td>
                @endfor
            </tr>
        </thead>
        <tbody>
            @foreach ($medicamentosGlobal as $medicamento)
                @php
                    $dosisBloque = array_slice($medicamento['dosis'], $inicio, $bloqueMaximo);
                @endphp

                {{-- Fila de valores --}}
                <tr>
                    <td colspan="2">{{ $medicamento['idReceta'] }}</td>
                    <td colspan="12">{{ $medicamento['nombre'] }}</td>
                    <td colspan="3">{{ $medicamento['via'] }}</td>
                    @for ($i = 0; $i < $bloqueMaximo; $i++)
                        <td>{{ $dosisBloque[$i]['valor'] ?? '' }}</td>
                    @endfor
                </tr>

                {{-- Fila de horas --}}
                <tr>
                    <td colspan="17"></td>
                    @for ($i = 0; $i < $bloqueMaximo; $i++)
                        <td>{{ $dosisBloque[$i]['hora'] ?? '' }}</td>
                    @endfor
                </tr>
            @endforeach
        </tbody>
    </table>
@endfor
