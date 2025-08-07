<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">CELULAR</th>
            <th style="font-weight: bold;">DNI</th>
            <th style="font-weight: bold;">APELLIDOS Y NOMBRES</th>
            <th style="font-weight: bold;">EDAD</th>
            <th style="font-weight: bold;">HISTORIA CLÍNICA</th>
            <th style="font-weight: bold;">CONSULTORIO</th>
            <th style="font-weight: bold;">ESPECIALISTA</th>
            <th style="font-weight: bold;">TIPO DE SEGURO</th>
            <th style="font-weight: bold;">SITUACIÓN LLAMADA</th>
            <th style="font-weight: bold;">TIPO DE LLAMADA</th>
            <th style="font-weight: bold;">OBSERVACIÓN</th>
            <th style="font-weight: bold;">FECHA</th>
            <th style="font-weight: bold;">HORA</th>
            <th style="font-weight: bold;">TURNO</th>
            <th style="font-weight: bold;">DISTRITO</th>
            <th style="font-weight: bold;">REFERENCIA</th>
            <th style="font-weight: bold;">HIS</th>
        </tr>
    </thead>
    <tbody class="border-box">
        @foreach ($citas as $hc)
            <tr class="border-box">
                <td class="border-box">{{ $hc->Telefono }}</td>
                <td class="border-box">{{ $hc->NroDocumento }}</td>
                <td class="border-box">
                    {{ strtoupper($hc->ApellidoPaterno . ' ' . $hc->ApellidoMaterno . ' ' . $hc->PrimerNombre . ' ' . $hc->SegundoNombre) }}
                </td>
                <td class="border-box">{{ $hc->Edad }}</td>
                <td class="border-box">{{ $hc->NroHistoriaClinica }}</td>
                <td class="border-box">{{ $hc->Servicio }}</td>
                <td class="border-box">{{ $hc->Doctor }}</td>
                <td class="border-box">{{ $hc->FuenteFinanciamiento }}</td>

                <td></td>
                <td></td>
                <td></td>

                <td class="border-box">{{ date('d/m/Y', strtotime($hc->Fecha)) }}</td>
                <td class="border-box">{{ date("g:i a", strtotime($hc->HoraInicio)) }}</td>
                <td>{{ (($hc->HoraInicio)<'13:00')?"MAÑANA":"TARDE" }}</td>
                <td class="border-box">{{ $hc->Referencia ?? 'JAÉN' }}</td>
                <td class="border-box">{{ ($hc->Referencia)?'SI':'NO' }}</td>
                <td class="border-box text-center" style="font-size: 10px;">{{ $hc->EstadoHis ?: 'NO TIENE' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
