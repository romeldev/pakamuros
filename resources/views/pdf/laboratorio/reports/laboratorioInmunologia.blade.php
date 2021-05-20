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
                    <th class="border-box" width="12%">Fecha</th>
                    <th class="border-box" width="7%">N° H.C.</th>
                    <th class="border-box">Apell. y Nomb.</th>
                    <th class="border-box" width="9%">Teléfono</th>
                    <th class="border-box" width="9%">Servicio</th>
                    <th class="border-box">Examen</th>
                    <th class="border-box">Prueba</th>
                    <th class="border-box">Resultado</th>
                </tr>
            </thead>
            @if (count($ordenes) > 0)
                <tbody class="border-box">
                    @foreach ($ordenes as $orden)
                        <tr class="border-box">
                            <td class="border-box" style="font-size: 10px;">
                                {{ date('Y-m-d H:i', strtotime($orden->FechaCreacion)) }}</td>
                            <td class="border-box" style="font-size: 10px;">{{ $orden->NroHistoriaClinica }}</td>
                            <td class="border-box" style="font-size: 10px;">{{ $orden->ApellidosNombres }}</td>
                            <td class="border-box" style="font-size: 10px;">{{ $orden->Telefono }}</td>
                            <td class="border-box" style="font-size: 10px;">{{ $orden->Servicio }}</td>
                            <td class="border-box" style="font-size: 10px;">{{ $orden->Examen }}</td>
                            <td class="border-box" style="font-size: 10px;">{{ $orden->Prueba }}</td>
                            <td class="border-box" style="font-size: 10px;">{{ $orden->Resultado }}</td>
                        </tr>
                    @endforeach
                </tbody>
            @else
                <tbody class="border-box">
                    <tr class="border-box">
                        <td class="border-box" style="font-size: 10px;" colspan="8">
                            No se encontraron resultados con los parametros de busqueda ingresados</td>
                    </tr>
                </tbody>
            @endif
        </table>
    </div>

</body>

</html>
