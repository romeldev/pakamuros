
<body>
    @php
        $programacion = $reporteCirujano->Programacion;
        $atencion = $programacion->Atencion;
        $paciente = $atencion->Paciente;
        $cirujanos = $reporteCirujano->cirujanos;
        $anestesiologos = $reporteCirujano->anestesiologos;
        $enfermeras = $reporteCirujano->enfermeras;
        $tecnicos = $reporteCirujano->tecnicos;

        $reporteAnestesiologo = $programacion->ReporteAnestesiologo;

        $diagnosticosPostSop = $reporteCirujano->ReporteCirujanoDiagnosticos;
        $cirugiasRealizadas = $reporteCirujano->ReporteCirujanoProcedimientos;
        $drenajescirujias = $reporteCirujano->reporteCirujanoDrenajes;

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

        <td colspan="8" class="bg-grey">TIPO</td>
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
        <tr>
            <td colspan="8" class="bg-grey">PROFESIONALES DE LA SALUD</td>
        </tr>

 
  
       @foreach($reporteCirujano->cirujanos as $cirujano)
       <tr>
           <td colspan="2" class="bg-grey" >CIRUJANOS(AS)</td>
           <td colspan="8"> {{ $cirujano->ApellidoPaterno }} {{ $cirujano->ApellidoMaterno }} {{ $cirujano->Nombres }}</td>
       </tr>
       @endforeach
    
      @foreach($reporteCirujano->anestesiologos as $anestesiologo)
      <tr>
          <td colspan="2" class="bg-grey" >ANESTESIOLOGOS(AS)</td>
          <td colspan="8"> {{ $anestesiologo->ApellidoPaterno }} {{ $anestesiologo->ApellidoMaterno }} {{ $anestesiologo->Nombres }}</td>
      </tr>
      @endforeach
      {{-- <tr>
        <td colspan="2" class="bg-grey">ENFERMEROS(AS)</td>
        <td colspan="6">
            @foreach($reporteCirujano->enfermeras as $enfermera)
            {{ $enfermera->ApellidoPaterno }}
            {{ $enfermera->ApellidoMaterno }}
            {{ $enfermera->Nombres }}
            @endforeach
        </td>
      </tr> --}}
        @foreach($reporteCirujano->enfermeras as $enfermera)
            <tr>
                <td colspan="2" class="bg-grey" >ENFERMERO(A)</td>
                <td colspan="8"> {{ $enfermera->ApellidoPaterno }} {{ $enfermera->ApellidoMaterno }} {{ $enfermera->Nombres }}</td>
            </tr>
        @endforeach
 
      @foreach($reporteCirujano->tecnicos as $tecnico)
      <tr>
          <td colspan="2" class="bg-grey" >TECNICOS ENFERMEROS(AS)</td>
          <td colspan="8"> {{ $tecnico->ApellidoPaterno }} {{ $tecnico->ApellidoMaterno }} {{ $tecnico->Nombres }}</td>
      </tr>
      @endforeach
        {{-- <tr><td colspan="8">&nbsp;</td></tr> --}}

        {{-- <tr>
            <td colspan="4" class="bg-grey">ANETESIA</td>
            <td colspan="4" class="bg-grey">CIRUGÍA</td>
        </tr> --}}
        {{-- <tr>
            <td colspan="2" class="bg-grey ">INICIO</td>
            <td colspan="2">{{ $reporteAnestesiologo->InicioAnestesia->format('d/m/Y H:i ') }}</td>
            <td colspan="2" class="bg-grey">INICIO</td>
            <td colspan="2">{{ $reporteAnestesiologo->InicioCirugia->format('d/m/Y H:i ') }}</td>
        </tr>
        <tr>
            <td colspan="2" class="bg-grey">FIN</td>
            <td colspan="2">{{ $reporteAnestesiologo->FinAnestesia->format('d/m/Y H:i ') }}</td>
            <td colspan="2" class="bg-grey" >FIN</td>
            <td colspan="2">{{ $reporteAnestesiologo->FinCirugia->format('d/m/Y H:i ') }}</td>
        </tr> --}}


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
        <tr>
            <td colspan="2" class="bg-grey">DRENAJES</td>
            <td colspan="6">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Descripción</th>
                            <th>Cantidad</th>
                            <th>Observación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reporteCirujano->reporteCirujanoDrenajes as $drenaje)
                            <tr>
                                <td>{{ $drenaje->Drenaje->Descripcion }}</td>
                                <td>{{ $drenaje->Cantidad }}</td>
                                <td>{{ $drenaje->Observacion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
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
