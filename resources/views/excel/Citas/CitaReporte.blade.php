<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">N° Historia Clínica</th>
            <th style="font-weight: bold;">N° Archivo</th>
            <th style="font-weight: bold;">Paciente</th>
            <th style="font-weight: bold;">Fecha Cita</th>
            <th style="font-weight: bold;">Profesional de la Salud</th>
            <th style="font-weight: bold;">Fecha Atención</th>
            <th style="font-weight: bold;">Servicio</th>
            <th style="font-weight: bold;">Consultorio</th>
     
          
        </tr>
    </thead>
    <tbody class="border-box">
        @foreach ($citas as $hc)
            <tr class="border-box">
                {{-- <td class="border-box" style="font-size: 10px;">{{ date('Y-m-d', strtotime($hc->Fecha)) }}</td> --}}
                {{-- <td class="border-box" style="font-size: 10px;">{{ $hc->HoraInicio }}</td> --}}
                <td class="border-box" style="font-size: 10px;">{{ $hc->NroDocumento }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $hc->NroHistoriaClinica }}</td>
                <td class="border-box" style="font-size: 10px;"> {{$hc->Paciente}}
                <td class="border-box" style="font-size: 10px;"> {{$hc->Fecha_Cita}}
                <td class="border-box" style="font-size: 10px;"> {{$hc->NOMBRE_MEDICO}}
                <td class="border-box" style="font-size: 10px;"> {{$hc->Fecha_Cita}}
                <td class="border-box" style="font-size: 10px;"> {{$hc->ESPECIALIDAD}}
                 <td class="border-box" style="font-size: 10px;"> {{$hc->CONSULTORIO}}

            </tr>
        @endforeach
    </tbody>
</table>
