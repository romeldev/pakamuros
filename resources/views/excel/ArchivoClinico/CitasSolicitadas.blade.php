<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">Fecha</th>
            <th style="font-weight: bold;">H.Inicio</th>
            <th style="font-weight: bold;">N° H.C.</th>
            <th style="font-weight: bold;">Apell. y Nomb.</th>
            <th style="font-weight: bold;">DNI/CE.</th>
            <th style="font-weight: bold;">Edad</th>
            <th style="font-weight: bold;">Teléfono</th>
            <th style="font-weight: bold;">Consultorio</th>
            <th style="font-weight: bold;">Médico</th>
            <th style="font-weight: bold;">F.Financia.</th>
            <th style="font-weight: bold;">N°Referen.</th>
            <th style="font-weight: bold;">Referen.</th>
            @if ($type != 'excel')
                <th style="font-weight: bold;">Diagnóstico</th>
            @endif
        </tr>
    </thead>
    <tbody class="border-box">
        @foreach ($citas as $hc)
            <tr class="border-box">
                <td class="border-box" style="font-size: 10px;">{{ date('Y-m-d', strtotime($hc->Fecha)) }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->HoraInicio }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->NroHistoriaClinica }}</td>
                <td class="border-box" style="font-size: 10px;">
                    {{ $hc->ApellidoPaterno . ' ' . $hc->ApellidoMaterno . ' ' . $hc->PrimerNombre . ' ' . $hc->SegundoNombre }}
                </td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->NroDocumento }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->Edad }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->Telefono }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->Servicio }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->Doctor }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->FuenteFinanciamiento }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->NroReferencia }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->Referencia }}</td>
                @if ($type != 'excel')
                    <td class="border-box" style="font-size: 10px;">{{ $hc->Diagnosticos }}</td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>
