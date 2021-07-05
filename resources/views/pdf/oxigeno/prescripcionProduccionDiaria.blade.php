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
                    <th class="border-box" width="8%">N° cuenta</th>
                    <th class="border-box" width="8%">N° H.C</th>
                    <th class="border-box" width="8%">N° Doc.</th>
                    <th class="border-box" width="8%">Teléfono</th>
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
                            {{ date('Y-m-d', strtotime($prescipcion->fecha_apertura)) }}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $prescipcion->id_atencion }}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $prescipcion->NroHistoriaClinica }}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $prescipcion->NroDocumento }}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $prescipcion->Telefono }}</td>
                        <td class="border-box" style="font-size: 10px;">
                            {{ $prescipcion->ApellidoPaterno . ' ' . $prescipcion->ApellidoMaterno . ' ' . $prescipcion->PrimerNombre }}
                        </td>
                        <td class="border-box" style="font-size: 10px;">{{ round($prescipcion->total, 2) }} m<sup>3</sup></td>
                    </tr>
                @endforeach
                <tr class="border-box">
                    <td class="border-box" style="font-size: 10px;" colspan="6">
                        <b>Total</b>
                    </td>
                    <td class="border-box" style="font-size: 10px;">{{ round($total, 2) }} m<sup>3</sup></td>
                </tr>
            </tbody>
        </table>
    </div>

</body>

</html>
