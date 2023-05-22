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
    @foreach ($resultado as $fecha => $prescripciones)
        <div class="title">FECHA: {{ $fecha }}</div>
        <div>
            <table class="full-width mt-10 mb-10">
                <thead class="">
                    <tr>
                        <th class="border-top-bottom desc-9 text-left" width="10%">F/H APERT.</th>
                        <th class="border-top-bottom desc-9 text-left" width="10%">F/H CIERRE</th>
                        <th class="border-top-bottom desc-9 text-left" width="7%">CONS. MIN.</th>
                        <th class="border-top-bottom desc-9 text-left" width="4%">FLUJO</th>
                        <th class="border-top-bottom desc-9 text-left" width="7%">N° RECETA</th>
                        <th class="border-top-bottom desc-9 text-left" width="22%">PRESCRIPTOR</th>
                        <th class="border-top-bottom desc-9 text-left" width="6%">ESTADO</th>
                        <th class="border-top-bottom desc-9 text-left" width="22%">CONTENEDOR</th>
                        <th class="border-top-bottom desc-9 text-left" width="10%">TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $subtotal = 0;
                    @endphp
                    @foreach ($prescripciones as $prescripcion)
                        @php
                            if ($prescripcion->id_estado !== 5) {
                                $subtotal += $prescripcion->total;
                                $total += $prescripcion->total;
                            }
                        @endphp
                        <tr>
                            <th class="desc-9 text-left font-none">
                                {{ $prescripcion->new_fecha_apertura . ' ' . substr($prescripcion->new_hora_apertura, 0, 5) }}
                            </th>
                            <th class="desc-9 text-left font-none">
                                @if ($prescripcion->new_fecha_cierre != null)
                                {{ $prescripcion->new_fecha_cierre . ' ' . substr($prescripcion->new_hora_cierre, 0, 5) }}
                                @endif
                            </th>
                            <th class="desc-9 text-left font-none">
                                {{ round($prescripcion->elapsed_time_in_min, 3) }} min</th>
                            <th class="desc-9 text-left font-none">
                                {{ $prescripcion->cantidad }} L/min</th>
                            <th class="desc-9 text-left font-none">
                                {{ $prescripcion->receta }}
                            </th>
                            <th class="desc-9 text-left font-none">
                                {{ $prescripcion->prescriptor }}</th>
                            <th class="desc-9 text-left font-none">
                                {{ $prescripcion->estado }}
                            </th>
                            <th class="desc-9 text-left font-none">
                                <ul>
                                    @foreach ($prescripcion->contenedores as $contenedor)
                                        @if ($contenedor->id_tipo_contenedor == 1)
                                            <li>{{ $contenedor->tipo. ' - ' . $contenedor->capacidad}} m<sup>3</sup> {{ ' - ' . $contenedor->serie }}</li>
                                        @else
                                            <li>{{ $contenedor->tipo . '-' . $contenedor->serie }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </th>
                            <th class="desc-9 text-left font-none">
                                {{ round($prescripcion->total, 3)}} <b>m<sup>3</sup></b>
                            </th>
                        </tr>
                    @endforeach
                    <tr>
                        <th class="border-bottom desc-9 text-left" colspan="8"><b>TOTAL</b>
                        </th>
                        <th class="border-bottom desc-9 text-left">
                            {{ round($subtotal, 3) }} <b>m<sup>3</sup></b>
                        </th>
                    </tr>
                </tbody>
            </table>
        </div>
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
            <td width="90%">
                <p class="desc">TOTAL CONSUMIDO:</p>
            </td>
            <td width="10%">
                <p class="desc"><b>{{ round($total, 3) }} m<sup>3</sup></b></p>
            </td>
        </tr>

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
