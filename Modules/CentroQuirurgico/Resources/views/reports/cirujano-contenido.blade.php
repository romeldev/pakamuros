
<body>
    @php
        $programacion = $reporteCirujano->Programacion;
        $atencion = $programacion->Atencion;
        $paciente = $atencion->Paciente;

        $reporteAnestesiologo = $programacion->ReporteAnestesiologo;

        $diagnosticosPostSop = $reporteCirujano->ReporteCirujanoDiagnosticos;
        $cirugiasRealizadas = $reporteCirujano->ReporteCirujanoProcedimientos;

        $diagnosticosPreSop = $programacion->ProgramacionDiagnosticos;
        $cirugiasPropuestas = $programacion->ProgramacionProcedimientos;

        $esEmergencia = $programacion->SolicitudSop->es_emergencia;

        $tipoCirugia = $esEmergencia===null? 'DIAP': ($esEmergencia===true? 'EMER' : 'ELEC');

    @endphp

    <table border="0">
        {{-- <tr>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
            <td width="12%"></td>
        </tr> --}}
        {{-- <tr>
            <td colspan="8" class="text-center text-bold" style="font-size: 24px">
                REPORTE CIRUJANO
            </td>
        </tr> --}}
        {{-- <tr><td colspan="8">&nbsp;</td></tr> --}}

        {{-- <tr>
            <td colspan="8" class="text-bold">
                PACIENTE: {{ $paciente->NombreCompleto }} <br>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                N° Historia: {{ $paciente->NumeroHistoria }} <br>
                N° Archivo: {{ $paciente->NumeroArchivo }}
            </td>
            <td colspan="2">
                Sexo: {{ $paciente->Sexo->Descripcion }} <br>
                Edad: {{ $atencion->EdadText }}
            </td>
            <td colspan="2">
                Cuenta: {{ $atencion->IdCuenta }} <br>
                Financiamiento: {{ $atencion->TipoFinanciamiento->Descripcion }}
            </td>
            <td colspan="2">

            </td>
        </tr>
        <tr><td colspan="8">&nbsp;</td></tr> --}}

        <tr>
            <td colspan="2" class="bg-grey">DIAGNÓSTICO PRE SOP:</td>
            <td colspan="6">
                @foreach ($diagnosticosPreSop as $detalle)
                    {{ $detalle->Diagnostico->Codigo.': '.$detalle->Diagnostico->Descripcion }}<br>
                @endforeach
            </td>
        </tr>

        <tr>
            <td colspan="2" class="bg-grey">CIRUGÍA PROPUESTA:</td>
            <td colspan="6">
                @foreach ($cirugiasPropuestas as $detalle)
                    {{ $detalle->Procedimiento->Codigo.': '.$detalle->Procedimiento->Nombre }}<br>
                @endforeach
            </td>
        </tr>
        {{-- <tr><td colspan="8">&nbsp;</td></tr> --}}

        <tr>
            <td colspan="4" class="bg-grey">ANETESIA</td>
            {{-- <td colspan="2"></td> --}}
            <td colspan="4" class="bg-grey">CIRUGÍA</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey ">INICIO</td>
            <td colspan="2">{{ $reporteAnestesiologo->InicioAnestesia->format('d/m/Y H:i ') }}</td>
            {{-- <td colspan="2"></td> --}}
            <td colspan="2" class="bg-grey">INICIO</td>
            <td colspan="2">{{ $reporteAnestesiologo->InicioCirugia->format('d/m/Y H:i ') }}</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">FIN</td>
            <td colspan="2">{{ $reporteAnestesiologo->FinAnestesia->format('d/m/Y H:i ') }}</td>
            {{-- <td colspan="2"></td> --}}
            <td colspan="2" class="bg-grey" >FIN</td>
            <td colspan="2">{{ $reporteAnestesiologo->FinCirugia->format('d/m/Y H:i ') }}</td>
        </tr>


        <tr>
            <td colspan="2" class="bg-grey ">DIAGNÓSTICO POST SOP:</td>
            <td colspan="6">
                @foreach ($diagnosticosPostSop as $detalle)
                    {{ $detalle->Diagnostico->Codigo.': '.$detalle->Diagnostico->Descripcion }}<br>
                @endforeach
            </td>
        </tr>

        <tr>
            <td colspan="2" class="bg-grey ">CIRUGÍA REALIZADA:</td>
            <td colspan="6">
                @foreach ($cirugiasRealizadas as $detalle)
                    {{ $detalle->Procedimiento->Codigo.': '.$detalle->Procedimiento->Nombre }}<br>
                @endforeach
            </td>
        </tr>

        <tr>
            <td colspan="3">
                @if ($tipoCirugia == 'ELEC')
                    <b>(X)</b>
                @else
                    <b>(&nbsp;)</b>
                @endif
                ELECTIVA
            </td>
            <td colspan="2">
                @if ($tipoCirugia == 'EMER')
                    <b>(X)</b>
                @else
                    <b>( )</b>
                @endif
                EMERGENCIA
            </td>
            <td colspan="3">
                @if ($tipoCirugia == 'DIAP')
                    <b>(X)</b>
                @else
                    <b>( )</b>
                @endif
                DIA/PROCEDIMIENTO
            </td>
        </tr>


        <tr>
            <td colspan="2" class="bg-grey" rowspan="2">RECUENTO DE GASAS:</td>
            <td colspan="3" class="bg-grey">COMPLETA</td>
            <td colspan="3" class="bg-grey">INCOMPLETA</td>
        </tr>
        <tr>
            {{-- Resultado de "Completa" --}}
            <td colspan="3" class="text-center">
                @if ($reporteCirujano->IdTipoRecuentoGasa == 1)
                    ✔
                @else
                    ☐
                @endif
            </td>
            
            {{-- Resultado de "Incompleta" --}}
            <td colspan="3" class="text-center">
                @if ($reporteCirujano->IdTipoRecuentoGasa == 2)
                    <div class="text-italic">
                        ✔  {{ $reporteCirujano->RecuentoGasasObservacion }}
                    </div>
                @else
                    ☐
                @endif
            </td>
        </tr>


        <tr>
            <td colspan="4" class="bg-grey">HALLAZGOS QUIRÚRGICOS</td>
            <td colspan="4" class="bg-grey">PROCEDIMIENTO QUIRÚRGICO</td>
        </tr>
        <tr>
            <td colspan="4">
                {{ $reporteCirujano->HallazgosQuirurgicos }}
            </td>
            <td colspan="4">
                {{ $reporteCirujano->ProcedimientoQuirurgico }}
            </td>
        </tr>
      
        <tr>
            <td colspan="2" class="bg-grey">MUESTRA QUIRÚRGICA:</td>
           
            <td colspan="6" class="text-bold">
               {{ $reporteCirujano->TieneMuestraQuirurgica? 'SI': 'NO' }}
            </td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">OBSERVACIONES</td>
           
            <td colspan="6" class="text-bold">
                {{ $reporteCirujano->Observaciones }}
            </td>
        </tr>


      

    </table>
</body>
</html>
