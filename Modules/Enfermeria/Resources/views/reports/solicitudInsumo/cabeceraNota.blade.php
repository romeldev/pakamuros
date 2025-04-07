@php
use Carbon\Carbon;
    $fechaApertura = new Carbon($notaenfermeria->FechaApertura);
    $fechaNacimiento = new Carbon($atencion->paciente->FechaNacimiento);
    $edad = $fechaNacimiento->diffInYears($fechaApertura);


     list($fechaApertura, $horaApertura) = explode(" ",$notaenfermeria->FechaApertura);
     list($fechaCierre, $horaCierre) = explode(" ",$notaenfermeria->FechaCierre);
     $horaApertura = substr($horaApertura, 0, 5);
    $horaCierre = substr($horaCierre, 0, 5);
    $filiacion = $atencion->DatosAdicionales->SisFiliacion;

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
<tr class="bg-grey"><!-- 12 -->
    <td class="border-bottom" colspan="4" >APELLIDO PATERNO</td>
    <td class="border-bottom" colspan="2">APELLIDO MATERNO</td>
    <td class="border-bottom" colspan="4">NOMBRE(S)</td>
    <td class="border-bottom">EDAD</td>
    <td class="border-bottom" style="width: 20%">N° HISTORIA CLÍNICA</td>
</tr>

<tr><!-- 12 -->
    <td class="border-bottom" colspan="4" >{{ $atencion->Paciente->ApellidoPaterno }}</td>
    <td class="border-bottom" colspan="2">{{ $atencion->Paciente->ApellidoMaterno }}</td>
    <td class="border-bottom" colspan="4">{{ $atencion->Paciente->Nombres }}</td>
    <td class="border-bottom">{{ $edad }}</td>
    <td class="border-bottom">{{ $atencion->Paciente->NumeroHistoria }}</td>
</tr>

<tr class="bg-grey">
    <td class="border-bottom" colspan="3">UPSS</td>
    <td class="border-bottom" colspan="1">PISO</td>
    <td class="border-bottom">SERVICIO</td>
    <td class="border-bottom" colspan="2">CAMA N°</td>
    <td class="border-bottom" colspan="4">TIPO DE SEGURO</td>
    <td class="border-bottom" >N° DE SEGURO</td>
</tr>

<tr>
    <td class="border-bottom" colspan="3">{{ $bHidrico->Estancia->Servicio->Especialidad->Ups->Denominacion }}</td>
    <td class="border-bottom" colspan="1">{{ $bHidrico->Estancia->Servicio->Especialidad->Piso}}</td>
    <td class="border-bottom">{{ $bHidrico->Estancia->Servicio->Nombre}}</td>
    <td class="border-bottom" colspan="2">{{ $bHidrico->Estancia->Cama->Codigo}}</td>
    <td class="border-bottom" colspan="4">{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
    <td class="border-bottom" >{{ $filiacion->CodigoAsegurado }}</td>
</tr>

<!--tr>
    <td class="text-right border-bottom" colspan="6">SIS</td>
    <td class="border-bottom">PART</td>
    <td class="text-left border-bottom" colspan="4">OTROS:</td>
</tr-->

<tr>
    <td class="text-left border-bottom" colspan="4">Fecha: {{ $bHidrico->FechaApertura->format('d/m/Y') }}</td>
    <td class="text-left border-bottom" colspan="1">Peso: {{ $bHidrico->Peso }}</td>
    <td class="text-left border-bottom" colspan="7">SUPERFICIE CORPORAL(PACIENTE PEDIÁTRICO): {{ $bHidrico->Sc }}</td>
</tr>