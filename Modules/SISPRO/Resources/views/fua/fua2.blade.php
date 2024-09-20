@php
    use Modules\SISPRO\Models\Maestra\Sexo;

    $TipoDocumento = $fua->TipoDocumento->Descripcion;
    $NroDocumento = $fua->NumeroDocumento;

    $FiliacionDisa = $fua->AfiliacionDisa;
    $FiliacionFormato = $fua->AfiliacionTipoFormato;
    $FiliacionNumero = $fua->AfiliacionNroFormato;

    $APaterno = $fua->ApellidoPaterno;
    $AMaterno = $fua->ApellidoMaterno;
    $PNombre = $fua->PrimerNombre;
    $ONombres = $fua->OtrosNombres;

    $SexoF = $fua->IdSexo==Sexo::FEMENINO? 'X': null;
    $SexoM = $fua->IdSexo==Sexo::MASCULINO? 'X': null;

    $EsGestante = $fua->IdCondicionMaterna==1? 'X': null;
    $EsPuerpera = $fua->IdCondicionMaterna==2? 'X': null;

    $FPartoDia = $fua->FechaParto? $fua->FechaParto->format('d'): null;
    $FPartoMes = $fua->FechaParto? $fua->FechaParto->format('m'): null;
    $FPartoAnio = $fua->FechaParto? $fua->FechaParto->format('Y'): null;

    $FNacDia = $fua->FechaNacimiento->format('d');
    $FNacMes = $fua->FechaNacimiento->format('m');
    $FNacAnio = $fua->FechaNacimiento->format('Y');

    $FFallDia = $fua->FechaFallecimiento? $fua->FechaFallecimiento->format('d') : null;
    $FFallMes = $fua->FechaFallecimiento? $fua->FechaFallecimiento->format('m') : null;
    $FFallAnio = $fua->FechaFallecimiento? $fua->FechaFallecimiento->format('Y') : null;

    $NroHistoria = $fua->NumeroHistoria;
    $Etnia = $fua->Etnia->Descripcion;
@endphp
<table>

    <tr>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="10%"></td>
        <td colspan="1" width="20%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="15%"></td>
    </tr>

    <tr>
        <td colspan="14" class="bbrl bt bold dark" style='font-weight: bold !important;'>DEL ASGURADO / USUARIO</td>
    </tr>
    <tr>
        <td colspan="4" class="bbrl bold dark" style='font-weight: bold !important;'>IDENTIFICACIÓN</td>
        <td colspan="6" class="bbr bold dark" style='font-weight: bold !important;'>CÓDIGO DEL ASEGURADO SIS</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important;'>ASEGURADO EN OTRAS IAFAS</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;'>TDI</td>
        <td colspan="3" class="bbr bold dark" style='font-weight: bold !important;'>N° DOCUMENTO DE IDENTIDAD</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'> DIRESA/OTROS</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important;'>NÚMERO</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>INSTITUCIÓN</td>
        <td colspan="3" class="bbr">{{--*--}}</td>
    </tr> 
    <tr>
        <td colspan="1" class="bbrl" style='font-size: 11pt; padding: 1px;'>{{ $TipoDocumento }}</td>
        <td colspan="3" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $NroDocumento }}</td>
        <td colspan="2" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $FiliacionDisa }}</td>
        <td colspan="2" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $FiliacionFormato }}</td>
        <td colspan="2" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $FiliacionNumero }}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>COD. SEGURO</td>
        <td colspan="3" class="bbr">{{--*--}}</td>
    </tr>

    <tr>
        <td colspan="10" class="bbrl bold dark" style='font-weight: bold !important;'>APELLIDO PATERNO</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important;'>APELLIDO MATERNO</td>
    </tr>
    <tr>
        <td colspan="10" class="bbrl" style='font-size: 11pt; padding: 1px;'>{{ $APaterno }}</td>
        <td colspan="4" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $AMaterno }}</td>
    </tr>
    <tr>
        <td colspan="10" class="bbrl bold dark" style='font-weight: bold !important;'>PRIMER NOMBRE</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important;'>OTROS NOMBRE</td>
    </tr>
    <tr>
        <td colspan="10" class="bbrl" style='font-size: 11pt; padding: 1px;'>{{ $PNombre }}</td>
        <td colspan="4" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $ONombres }}</td>
    </tr>

    <tr>
        <td colspan="3" class="bbrl bold dark" style='font-weight: bold !important;'>SEXO</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>FECHA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>DIA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>MES</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>AÑO</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>N° DE HISTORIA CLÍNICA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>ETNIA</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important;'>MASCULINO</td>
        <td colspan="1" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $SexoM }}</td>
        <td colspan="2" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>FECHA PROBABLE DE PARTO / FECHA DE PARTO</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $FPartoDia }}</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $FPartoMes }}</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $FPartoAnio }}</td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $NroHistoria }}</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $Etnia }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important;'>FEMENINO</td>
        <td colspan="1" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $SexoF }}</td>
    </tr>
    <tr>
        <td colspan="3" class="bbrl bold dark" style='font-weight: bold !important;'>SALUD MATERNA</td>
        <td colspan="2" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>FECHA DE NACIMIENTO</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $FNacDia }}</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $FNacMes }}</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'>{{ $FNacAnio }}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>DNI/CNV/AFILIACION DEL RN1</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important;'>GESTANTE</td>
        <td colspan="1" class="bbrl" style='font-size: 11pt; padding: 1px;'>{{ $EsGestante }}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>DNI/CNV/AFILIACION DEL RN2</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
    </tr>
    <!-- DIMENSIONAR -->
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important;' >PUERPERA</td>
        <td colspan="1" class="bbr" style='font-size: 11pt; padding: 1px;'> {{ $EsPuerpera }}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>FECHA DE FALLECIMIENTO</td>
        <td colspan="2" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $FFallDia }}</td>
        <td colspan="2" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $FFallMes }}</td>
        <td colspan="2" class="bbr" style='font-size: 11pt; padding: 1px;'>{{ $FFallAnio }}</td>
        <td colspan="2" class="bbr bold dark"  style='font-weight: bold !important;'>DNI/CNV/AFILIACION DEL RN1</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
    </tr>
</table>