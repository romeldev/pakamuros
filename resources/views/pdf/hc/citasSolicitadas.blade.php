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
                    <th class="border-box" width="8%">Fecha</th>
                    <th class="border-box" width="7%">H.Inicio</th>
                    <th class="border-box" width="7%">N° H.C.</th>
                    <th class="border-box">Apell. y Nomb.</th>
                    <th style="font-weight: bold;">DNI/CE.</th>
                    <th style="font-weight: bold;">EDAD</th>
                    <th class="border-box" width="9%">Teléfono</th>
                    <th class="border-box">Servicio</th>
                    <th class="border-box">Médico</th>
                    <th class="border-box">F.Financia.</th>
                    <th class="border-box">Referen.</th>
                </tr>
            </thead>
            <tbody class="border-box">
                @foreach ($historias as $hc)
                    <tr class="border-box">
                        <td class="border-box" style="font-size: 10px;">{{ date('Y-m-d', strtotime($hc->Fecha ))}}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $hc->HoraInicio }}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $hc->NroHistoriaClinica }}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $hc->ApellidoPaterno ." ". $hc->ApellidoMaterno." ". $hc->PrimerNombre." ". $hc->SegundoNombre}}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $hc->NroDocumento }}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $hc->Edad }}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $hc->Telefono}}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $hc->Servicio}}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $hc->Doctor}}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $hc->FuenteFinanciamiento}}</td>
                        <td class="border-box" style="font-size: 10px;">{{ $hc->Referencia}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>

</html>
