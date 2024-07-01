@php
    $atencion = $balanceHidrico->Atencion;
    $filiacion = $atencion->DatosAdicionales->SisFiliacion;
    $edad = $balanceHidrico->FechaApertura->diffInYears($atencion->Paciente->FechaNacimiento);
@endphp
<tr class="bg-grey"><!-- 11 -->
    <td class="border-bottom" colspan="2" >APELLIDO PATERNO</td>
    <td class="border-bottom" colspan="3">APELLIDO MATERNO</td>
    <td class="border-bottom" colspan="4">NOMBRE(S)</td>
    <td class="text-center border-bottom">EDAD</td>
    <td class="text-center border-bottom" style="width: 20%">N° HISTORIA CLÍNICA</td>
</tr>

<tr><!-- 11 -->
    <td class="border-bottom" colspan="2" >{{ $atencion->Paciente->ApellidoPaterno }}</td>
    <td class="border-bottom" colspan="3">{{ $atencion->Paciente->ApellidoMaterno }}</td>
    <td class="border-bottom" colspan="4">{{ $atencion->Paciente->Nombres }}</td>
    <td class="border-bottom">{{ $edad }}</td>
    <td class="border-bottom">{{ $atencion->Paciente->NumeroHistoria }}</td>
</tr>

<tr class="bg-grey">
    <td class="text-center border-bottom">UPSS</td>
    <td class="text-center border-bottom" colspan="2">PISO</td>
    <td class="text-center border-bottom">SERVICIO</td>
    <td class="text-center border-bottom" colspan="2">CAMA N°</td>
    <td class="text-center border-bottom" colspan="4">TIPO DE SEGURO</td>
    <td class="text-center border-bottom" >N° DE SEGURO</td>
</tr>

<tr>
    <td class="text-center border-bottom">&nbsp;</td>
    <td class="text-center border-bottom" colspan="2">&nbsp;</td>
    <td class="text-center border-bottom">&nbsp;</td>
    <td class="text-center border-bottom" colspan="2">{{ $balanceHidrico->Estancia->Cama->Codigo}}</td>
    <td class="text-center border-bottom" colspan="4">{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
    <td class="text-center border-bottom" >{{ $filiacion->CodigoAsegurado }}</td>
</tr>

<!--tr>
    <td class="text-right border-bottom" colspan="6">SIS</td>
    <td class="border-bottom">PART</td>
    <td class="text-left border-bottom" colspan="4">OTROS:</td>
</tr-->

<tr>
    <td class="text-left border-bottom" colspan="2">Fecha: {{ $balanceHidrico->FechaApertura->format('d/m/Y') }}</td>
    <td class="text-left border-bottom" colspan="4">Peso: {{ $balanceHidrico->Peso }}</td>
    <td class="text-left border-bottom" colspan="5">SUPERFICIE CORPORAL(PACIENTE PEDIÁTRICO): {{ $balanceHidrico->Sc }}</td>
</tr>