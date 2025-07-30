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
<thead>
    <!--tr>
        
        <td class="bn1">1</td>
        <td class="bn1">2</td>
        <td class="bn1">3</td>
        <td class="bn1">4</td>
        <td class="bn1">5</td>
        <td class="bn1">6</td>
        <td class="bn1">7</td>
        <td class="bn1">8</td>
        <td class="bn1">9</td>
        <td class="bn1">10</td>
        <td class="bn1">11</td>
        <td class="bn1">12</td>

    </tr-->
</thead>

<tr class="bg-grey "><!-- 12 -->
    <td class="border-bottom " colspan="2">APELLIDO PATERNO</td>
    <td class="border-bottom" colspan="2">APELLIDO MATERNO</td>
    <td class="border-bottom" colspan="3">NOMBRE(S)</td>
    <td class="border-bottom">EDAD</td>
    <td class="border-bottom">SEXO</td>
</tr>
<tr><!-- 12 -->
    <td class="border-bottom" colspan="2">{{ $atencion->Paciente->ApellidoPaterno }}</td>
    <td class="border-bottom" colspan="2">{{ $atencion->Paciente->ApellidoMaterno }}</td>
    <td class="border-bottom" colspan="3">{{ $atencion->Paciente->Nombres }}</td>
    <td class="border-bottom">{{ $atencion->EdadText }}</td>
    <td class="border-bottom">{{  $paciente->Sexo->Descripcion }}</td>
</tr>
<tr class="bg-grey"><!-- 12 -->
    <td class="border-bottom" colspan="2">N° HISTORIA</td>
    <td class="border-bottom" colspan="2">N° ARCHIVO</td>
    <td class="border-bottom" colspan="1">CUENTA</td>
    <td class="border-bottom" colspan="3">SERVICIO</td>   
    <td class="border-bottom">FINANCIEAMIENTO</td>
    
</tr>
<tr><!-- 12 -->
    <td class="border-bottom" colspan="2">{{ $paciente->NumeroHistoria}}</td>
    <td class="border-bottom" colspan="2">{{ $paciente->NumeroArchivo }}</td>
    <td class="border-bottom" colspan="1">{{$atencion->IdCuenta }}</td>
    <td class="border-bottom" colspan="3">{{  $atencion->servicioEgreso->Nombre }}</td>  
    <td class="border-bottom">{{  $atencion->TipoFinanciamiento->Descripcion }}</td>
</tr>