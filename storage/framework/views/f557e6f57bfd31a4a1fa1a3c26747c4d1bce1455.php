<?php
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
?>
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
        <td colspan="14" class="bbrl bt bold dark" style='font-weight: bold !important; padding: 1px;'>DEL ASGURADO / USUARIO</td>
    </tr>
    <tr>
        <td colspan="4" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>IDENTIFICACIÓN</td>
        <td colspan="6" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>CÓDIGO DEL ASEGURADO SIS</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>ASEGURADO EN OTRAS IAFAS</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>TDI</td>
        <td colspan="3" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>N° DOCUMENTO DE IDENTIDAD</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'> DIRESA/OTROS</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>NÚMERO</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>INSTITUCIÓN</td>
        <td colspan="3" class="bbr"></td>
    </tr> 
    <tr>
        <td colspan="1" class="bbrl" style='font-size: 9pt; padding: 1px;'><?php echo e($TipoDocumento); ?></td>
        <td colspan="3" class="bbr" style='font-size: 9pt; padding: 1px;'><?php echo e($NroDocumento); ?></td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'><?php echo e($FiliacionDisa); ?></td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'><?php echo e($FiliacionFormato); ?></td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'><?php echo e($FiliacionNumero); ?></td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>COD. SEGURO</td>
        <td colspan="3" class="bbr"></td>
    </tr>

    <tr>
        <td colspan="10" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>APELLIDO PATERNO</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>APELLIDO MATERNO</td>
    </tr>
    <tr>
        <td colspan="10" class="bbrl" style='font-size: 9pt; padding: 1px;'><?php echo e($APaterno); ?></td>
        <td colspan="4" class="bbr" style='font-size: 9pt; padding: 1px;'><?php echo e($AMaterno); ?></td>
    </tr>
    <tr>
        <td colspan="10" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>PRIMER NOMBRE</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>OTROS NOMBRE</td>
    </tr>
    <tr>
        <td colspan="10" class="bbrl" style='font-size: 9pt; padding: 1px;'><?php echo e($PNombre); ?></td>
        <td colspan="4" class="bbr" style='font-size: 9pt; padding: 1px;'><?php echo e($ONombres); ?></td>
    </tr>

    <tr>
        <td colspan="3" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>SEXO</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>FECHA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>DIA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>MES</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>AÑO</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>N° DE HISTORIA CLÍNICA</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>ETNIA</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>MASCULINO</td>
        <td colspan="1" class="bbr" style='font-size: 9pt; padding: 1px;'><?php echo e($SexoM); ?></td>
        <td colspan="2" class="bbr bold dark" rowspan="2" style='font-weight: bold !important; padding: 1px;'>FECHA PROBABLE DE PARTO / FECHA DE PARTO</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'><?php echo e($FPartoDia); ?></td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'><?php echo e($FPartoMes); ?></td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'><?php echo e($FPartoAnio); ?></td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'><?php echo e($NroHistoria); ?></td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'><?php echo e($Etnia); ?></td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>FEMENINO</td>
        <td colspan="1" class="bbr" style='font-size: 9pt; padding: 1px;'><?php echo e($SexoF); ?></td>
    </tr>
    <tr>
        <td colspan="3" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>SALUD MATERNA</td>
        <td colspan="2" class="bbr bold dark" rowspan="2" style='font-weight: bold !important; padding: 1px;'>FECHA DE NACIMIENTO</td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'><?php echo e($FNacDia); ?></td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'><?php echo e($FNacMes); ?></td>
        <td colspan="2" class="bbr" rowspan="2" style='font-size: 9pt; padding: 1px;'><?php echo e($FNacAnio); ?></td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>DNI/CNV/AFILIACION DEL RN1</td>
        <td colspan="1" class="bbr"></td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>GESTANTE</td>
        <td colspan="1" class="bbrl" style='font-size: 9pt; padding: 1px;'><?php echo e($EsGestante); ?></td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>DNI/CNV/AFILIACION DEL RN2</td>
        <td colspan="1" class="bbr"></td>
    </tr>
    <!-- DIMENSIONAR -->
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;' >PUERPERA</td>
        <td colspan="1" class="bbr" style='font-size: 9pt; padding: 1px;'> <?php echo e($EsPuerpera); ?></td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>FECHA DE FALLECIMIENTO</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'><?php echo e($FFallDia); ?></td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'><?php echo e($FFallMes); ?></td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'><?php echo e($FFallAnio); ?></td>
        <td colspan="2" class="bbr bold dark"  style='font-weight: bold !important; padding: 1px;'>DNI/CNV/AFILIACION DEL RN1</td>
        <td colspan="1" class="bbr"></td>
    </tr>
</table><?php /**PATH D:\developer\laravel\pakamuros\Modules/SISPRO\Resources/views/fua/fua2.blade.php ENDPATH**/ ?>