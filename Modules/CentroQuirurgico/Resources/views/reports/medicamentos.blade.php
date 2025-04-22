@foreach ($recetaData as $receta)
    @foreach ($receta->cabecerasReceta as $cabecera)

        @php
            $medicamentos = [];
            $maxDosis = 0;
        @endphp

        {{-- Recorremos los detalles para recolectar medicamentos y sus dosis --}}
        @foreach ($cabecera->detalles as $detalle)
            @foreach ($detalle->detallesDosis as $dosis)
                @php
                    $nombreMedicamento = $dosis->item->Nombre ?? 'No especificado';
                    $via = $dosis->IdVia == 1 ? 'Oral' : 'Otro';

                    // Formateamos la hora a HH:mm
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
            // Limitar a un máximo de 24 dosis
            $maxDosis = min($maxDosis, 23);
        @endphp

        {{-- Tabla nueva para mostrar medicamentos y dosis --}}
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
                    {{-- Fila de dosis --}}
                    <tr>
                        <td colspan="14">{{ $medicamento['nombre'] }}</td>
                        <td colspan="3">{{ $medicamento['via'] }}</td>
                        @for ($i = 0; $i < $maxDosis; $i++)
                            <td>{{ $medicamento['dosis'][$i]['valor'] ?? '' }}</td>
                        @endfor
                    </tr>

                    {{-- Fila de horas --}}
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
@endforeach