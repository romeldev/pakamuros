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
    @foreach ($resultado as $key_prescripcion => $prescripciones)
        <div class="title">N° CUENTA: {{ $key_prescripcion }} - PACIENTE: {{ $prescripciones[0]->paciente }}</div>
        <div>
            <table class="full-width mt-10 mb-10">
                <thead class="">
                    <tr>
                        <th class="border-top-bottom desc-9 text-left" width="8%">Servicio</th>
                        <th class="border-top-bottom desc-9 text-left" width="11%">HORA APERT.</th>
                        <th class="border-top-bottom desc-9 text-left" width="8%">Cons. Min.</th>
                        <th class="border-top-bottom desc-9 text-left" width="8%">FLUJO</th>
                        <th class="border-top-bottom desc-9 text-left" width="8%">N° RECETA</th>
                        <th class="border-top-bottom desc-9 text-left" width="20%">PRESCRIPTOR</th>
                        <th class="border-top-bottom desc-9 text-left" width="6%">ESTADO</th>
                        <th class="border-top-bottom desc-9 text-left" width="22%">CONTENEDOR</th>
                        <th class="border-top-bottom desc-9 text-left" width="9%">TOTAL</th>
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
                            <th class="desc-9 text-left font-none" style="font-size: 7px;">
                                {{ $prescripcion->servicio}}
                            </th>
                            <th class="desc-9 text-left font-none" style="font-size: 7px;">
                                {{ $prescripcion->fecha_apertura . ' ' . substr($prescripcion->hora_apertura, 0, 5) }}
                            </th>
                            <th class="desc-9 text-left font-none" style="font-size: 7px;">
                                {{ $prescripcion->elapsed_time_in_min }} min</th>
                            <th class="desc-9 text-left font-none" style="font-size: 7px;">
                                {{ $prescripcion->cantidad }} L/min</th>
                            <th class="desc-9 text-left font-none" style="font-size: 7px;">
                                {{ $prescripcion->receta }}
                            </th>
                            <th class="desc-9 text-left font-none" style="font-size: 7px;">
                                {{ $prescripcion->prescriptor }}</th>
                            <th class="desc-9 text-left font-none" style="font-size: 7px;">
                                {{ $prescripcion->estado }}
                            </th>
                            <th class="desc-9 text-left font-none" style="font-size: 7px;">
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
                            <th class="desc-9 text-left font-none" style="font-size: 7px;">
                                {{ round($prescripcion->total, 3) }} <b>m<sup>3</sup></b>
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
            <td width="91%">
                <p class="desc">TOTAL CONSUMIDO:</p>
            </td>
            <td width="9%">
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
