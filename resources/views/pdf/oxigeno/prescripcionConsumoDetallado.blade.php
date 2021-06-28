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
        <table class="col-12 examen pb-2 border-box table-breaker">
            <thead class="border-box">
                <tr class="border-box">
                    <th class="border-box" width="12%">Fecha Apertura</th>
                    <th class="border-box" width="12%">Fecha Cierre</th>
                    <th class="border-box" width="8%">N° cuenta</th>
                    <th class="border-box" width="8%">N° H.C</th>
                    <th class="border-box" width="8%">Cantidad</th>
                    <th class="border-box" width="8%">Estado</th>
                    <th class="border-box">Paciente</th>
                    <th class="border-box" width="8%">Total</th>
                </tr>
            </thead>
            <tbody class="border-box">
                @php
                    $total = 0;
                @endphp
                @foreach ($resultado as $prescipcion)
                    @php
                        $total = $total + $prescipcion->total;
                    @endphp
                    <tr class="border-box">
                        <td class="border-box" style="font-size: 10px;">
                            {{ date('Y-m-d H:m:s', strtotime($prescipcion->fecha_apertura . ' ' . $prescipcion->hora_apertura)) }}
                        </td>
                        <td class="border-box" style="font-size: 10px;">
                            {{ $prescipcion->fecha_cierre != null ? date('Y-m-d H:m:s', strtotime($prescipcion->fecha_cierre . ' ' . $prescipcion->hora_cierre)): "" }}
                        </td>
                        <td class="border-box" style="font-size: 10px;">{{ $prescipcion->id_atencion }}</td>
                        <td class="border-box" style="font-size: 10px;">{{$prescipcion->NroHistoriaClinica }}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $prescipcion->cantidad }} L/min</td>
                        <td class="border-box" style="font-size: 10px;">{{ $prescipcion->estado }}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $prescipcion->Paciente }}</td>
                        <td class="border-box" style="font-size: 10px;">{{ round($prescipcion->total, 2) }} m<sup>3</sup></td>
                    </tr>
                @endforeach
                <tr class="border-box">
                    <td class="border-box" style="font-size: 10px;" colspan="7">
                        <b>Total</b>
                    </td>
                    <td class="border-box" style="font-size: 10px;">{{ round($total, 2) }} m<sup>3</sup></td>
                </tr>
            </tbody>
        </table>
    </div>

</body>

</html>
