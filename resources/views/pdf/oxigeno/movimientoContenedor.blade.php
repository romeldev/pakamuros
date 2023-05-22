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
        $total = 0;
    @endphp
    @foreach ($resultado as $fecha => $motivos)
        <div class="title">FECHA: {{ $fecha }}</div>
        @foreach ($motivos as $motivo => $movimientos)
        <div class="sub-title">Motivo: {{ $motivo }}</div>
            <div>
                <table class="full-width mt-10 mb-10">
                    <thead class="">
                        <tr>
                            <th class="border-top-bottom desc-9 text-left" width="15%">Raz. Social</th>
                            <th class="border-top-bottom desc-9 text-left" width="13%">Ser. Origen</th>
                            <th class="border-top-bottom desc-9 text-left" width="13%">Ser. Destino</th>
                            <th class="border-top-bottom desc-9 text-left" width="13%">Registra</th>
                            <th class="border-top-bottom desc-9 text-left" width="14%">Transporta</th>
                            <th class="border-top-bottom desc-9 text-left" width="11%">Recepciona</th>
                            <th class="border-top-bottom desc-9 text-left" width="12%">Contenedores</th>
                            <th class="border-top-bottom desc-9 text-left" width="9%">Fecha Traslado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $subtotal = 0;
                        @endphp
                        @foreach ($movimientos as $movimiento)
                            @php /*
                                if ($prescripcion->id_estado !== 5) {
                                    $subtotal += $prescripcion->total;
                                    $total += $prescripcion->total;
                                }*/
                            @endphp
                            <tr >
                                <td class="desc-9 text-left font-none align-top border-bottom-groove">
                                    {{ $movimiento['razon_social'] }}</td>
                                <td class="desc-9 text-left font-none align-top border-bottom-groove">
                                    {{ $movimiento['servicio_origen'] }}</td>
                                <td class="desc-9 text-left font-none align-top border-bottom-groove">
                                    {{ $movimiento['servicio_destino'] }}
                                </td>
                                <td class="desc-9 text-left font-none align-top border-bottom-groove">
                                    {{ $movimiento['emp_reg'] }}</td>
                                <td class="desc-9 text-left font-none align-top border-bottom-groove">
                                    {{ $movimiento['emp_transp'] }}
                                </td>
                                <td class="desc-9 text-left font-none align-top border-bottom-groove">
                                    {{ $movimiento['emp_rec'] }}
                                </td>
                                <td class="desc-9 text-left font-none align-top border-bottom-groove">
                                    <ul>
                                        @foreach ($movimiento['contenedores'] as $contenedor)
                                            @if ($contenedor['id_tipo_contenedor'] == 1)
                                                <li>{{ $contenedor['tipo']. ' - ' . $contenedor['capacidad']}} m<sup>3</sup> {{ $contenedor['serie'] }}</li>
                                            @else
                                                <li>{{ $contenedor['tipo'] . '-' . $contenedor['serie'] }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="desc-9 text-left font-none align-top border-bottom-groove">
                                    {{ $movimiento['fecha_traslado']}} {{date('h:i:s A', strtotime($movimiento['hora_traslado']))}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    @endforeach
    <table class="full-width">
        <tr>
            <td class="text-left">
                <h4>RESUMEN DE CONSUMO DE OXIGENO</h4>
            </td>
        </tr>¿
    </table>
    <table class="full-width mb-20">
        <tr>
            <td>
                <p class="desc">Observaciones:
                    <br>
                    <br>
                    <br>
                    <br>
                </p>
            </td>
            <td>
                <p class="desc"></p>
            </td>
        </tr>
    </table>
    <div class="mb-20 mt-20"></div>
    <table class="full-width mt-20">
        <tr>
            <td width="" class="text-center pt-3">
                <p class="desc">.................................................</p>
                <p class="desc">Firma Encargado Turno</p>
            </td>
            <td width="" class="text-center pt-3">
                <p class="desc">.................................................</p>
                <p class="desc">Firma Recepción Farmacia</p>
            </td>
        </tr>
    </table>
</body>


</html>
