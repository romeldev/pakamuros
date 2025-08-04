<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th style="font-weight: bold; width: 12px;">Fecha Cita</th>
            <th style="font-weight: bold; width: 8px;">Hora Cita</th>
            <th style="font-weight: bold; width: 8px;">N° Archivo</th>
            <th style="font-weight: bold; width: 30px;">Paciente</th>
            <th style="font-weight: bold; width: 30px;">N° Cuenta</th>
            <th style="font-weight: bold; width: 12px;">N° Historia</th>
            <th style="font-weight: bold; width: 8px;">Edad</th>
            <th style="font-weight: bold; width: 12px;">Teléfono</th>
            <th style="font-weight: bold; width: 25px;">Consultorio</th>
            <th style="font-weight: bold; width: 30px;">P. de la Salud</th>
            <th style="font-weight: bold; width: 15px;">Egreso</th>
            <th style="font-weight: bold; width: 12px;">Financiamiento</th>
            <th style="font-weight: bold; width: 12px;">N° Referencia</th>
            <th style="font-weight: bold; width: 30px;">Referencia</th>
            <th style="font-weight: bold; width: 20px;">HIS</th>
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
                <td class="border-box" style="font-size: 10px;">{{ $hc->IdCuentaAtencion }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->NroDocumento }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->Edad }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->Telefono }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->Servicio }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->Doctor }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->FechaEgreso }} {{ $hc->HoraEgreso }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->FuenteFinanciamiento }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->NroReferencia }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->Referencia }}</td>
                <td class="border-box text-center" style="font-size: 10px;">{{ $hc->EstadoHis ?: 'NO TIENE' }}</td>
                @if ($type != 'excel')
                    <td class="border-box" style="font-size: 10px;">{{ $hc->Diagnosticos }}</td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>
