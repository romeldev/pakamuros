@php
$anamnesis = $reporteEnfermeria->Anamnesis;
$atencion = $reporteEnfermeria->Atencion;
$paciente = $atencion->Paciente;
// $edad = $atencion->Paciente->FechaNacimiento;
$edad = date('Y-m-d', strtotime($atencion->Paciente->FechaNacimiento));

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
    {{-- <td class="border-bottom " colspan="2">APELLIDO PATERNO</td>
    <td class="border-bottom" colspan="2">APELLIDO MATERNO</td>
    <td class="border-bottom" colspan="2">NOMBRE(S)</td> --}}
    <td class="border-bottom" colspan="5">NOMBRES COMPLETOS</td>
    <td class="border-bottom" colspan="2">EDAD</td>
    <td class="border-bottom" >SEXO</td>
    <td class="border-bottom" colspan="1">N° HISTORIA</td>
</tr>
<tr><!-- 12 -->
    <td class="border-bottom" colspan="5">{{ $atencion->Paciente->NombreCompleto}}</td>
    {{-- <td class="border-bottom" colspan="2">{{ $atencion->Paciente->ApellidoMaterno }}</td>
    <td class="border-bottom" colspan="2">{{ $atencion->Paciente->Nombres }}</td> --}}
    <td class="border-bottom" colspan="2">{{ $atencion->EdadText }}</td>
    <td class="border-bottom" >{{  $paciente->Sexo->Descripcion }}</td>
    <td class="border-bottom" colspan="1">{{ $paciente->NumeroHistoria}}</td>

</tr>
<tr class="bg-grey"><!-- 12 -->
    {{-- <td class="border-bottom" colspan="2">N° HISTORIA</td> --}}
    <td class="border-bottom" colspan="1">N° ATENCIÓN</td>
    <td class="border-bottom" colspan="1">UPSS</td>
    <td class="border-bottom" colspan="3">SERVICIO</td>
    <td class="border-bottom" colspan="2">CAMA N°</td>
    <td class="border-bottom">TiPO DE SEGURO</td>
    <td class="border-bottom">Nº DE SEGURO</td>
</tr>
<tr><!-- 12 -->
    {{-- <td class="border-bottom" colspan="2">{{ $paciente->NumeroHistoria}}</td> --}}
    <td class="border-bottom" colspan="1">{{ $atencion->IdAtencion}}</td>
    <td class="border-bottom" colspan="1">{{ $atencion->EstanciaActual->Servicio->Especialidad->Ups->Denominacion}}</td>
    <td class="border-bottom" colspan="3">{{$atencion->EstanciaActual->Servicio->Nombre}}</td>
    <td class="border-bottom" colspan="2">{{  $atencion->EstanciaActual->Cama->Codigo}}</td>
    <td class="border-bottom">{{  $atencion->FuenteFinanciamiento->Descripcion}}</td>
    <td class="border-bottom">{{  $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado}}</td>
</tr>