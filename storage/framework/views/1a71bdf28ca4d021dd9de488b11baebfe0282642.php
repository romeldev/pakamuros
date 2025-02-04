
<?php
    use Modules\SISPRO\Models\Maestra\OrigenPersonal;
    use Modules\SISPRO\Models\Maestra\LugarAtencion;
    use Modules\SISPRO\Models\Maestra\TipoAtencion;


    $CodigoIpress = $fua->IpressRenaes;
    $NombreIpress = $fua->Ipress->Nombre;

    $DeLaIpress = $fua->PersonalAtiende==OrigenPersonal::DEL_ESTABLECIMIENTO? 'X' : null;
    $Itinerante = $fua->PersonalAtiende==OrigenPersonal::ITINERANTE? 'X' : null;
    $OfertaFlexible = $fua->PersonalAtiende==OrigenPersonal::ORFERTA_FLEXIBLE? 'X' : null;
    $CodigoOfertaFlexible = $fua->CodigoOfertaFlexible?? null;

    $LugarAtencionIntramural = $fua->IdLugarAtencion==LugarAtencion::INTRAMURAL? 'X' : null;
    $LugarAtencionExtramural = $fua->IdLugarAtencion==LugarAtencion::EXTRAMURAL? 'X' : null;

    $AtencionAmbulatoria = $fua->IdTipoAtencion==TipoAtencion::AMBULATORIA? 'X' : null;
    $AtencionReferencia = $fua->IdTipoAtencion==TipoAtencion::REFERENCIA? 'X' : null;
    $AtencionEmergencia = $fua->IdTipoAtencion==TipoAtencion::EMERGENCIA? 'X' : null;

    if($fua->IdTipoAtencion==TipoAtencion::REFERENCIA) {
        $ReferenciaOrigenCodigo = $fua->OrigenRefRenaes;
        $ReferenciaOrigenNombre = $fua->establecimientoOrigen->Nombre;
        $ReferenciaOrigenNumero = $fua->OrigenRefNumero;
    }else {
        $ReferenciaOrigenCodigo = null;
        $ReferenciaOrigenNombre = null;
        $ReferenciaOrigenNumero = null;
    }
?>
<table   >
    <tr>
        <td colspan="10" class="ba bold dark" style='font-weight: bold !important;'>DE LA INSTITUCION PRESTADORA DE SERVICIOS DE SALUD</td>
    </tr>

    <tr>
        <td colspan="3" class="bbrl bold dark" style='font-weight: bold !important;'>CÓDIGO RENAES DE LA IPRESS</td>
        <td colspan="7" class="bbr bold dark" style='font-weight: bold !important;' >NOMBRE DE LA IPRESS QUE REALIZA LA ATENCIÓN</td>
    </tr>
    <tr>

        <td colspan="3" class="bbrl" style='font-size: 11pt; padding: 1px;'><?php echo e($CodigoIpress); ?></td>
        <td colspan="7" class="bbr" style='font-size: 11pt; padding: 1px;'><?php echo e($NombreIpress); ?></td>
    </tr>

    <tr>
        <td colspan="3" class="bbrl bold dark" style='font-weight: bold !important;'>PERSONAL QUE ATIENDE</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>LUGAR DE ATENCIÓN</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>ATENCIÓN</td>
        <td colspan="3" class="bbr bold dark" style='font-weight: bold !important;'>REFERENCIA REALIZADA POR</td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;'>DE LA IPRESS</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'><?php echo e($DeLaIpress); ?></td>
        <td colspan="1" class="bbr bold dark"  style='font-weight: bold !important;'>CODIGO DE LA OFERTA FLEXIBLE</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>INTRAMURAL</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'><?php echo e($LugarAtencionIntramural); ?></td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>AMBULATORIA</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'><?php echo e($AtencionAmbulatoria); ?></td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>CÓD.RENAES</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>NOMBRE DE LA IPRESS U OFERTA FLEXIBLE</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>N° HOJA DE REFERENCIA</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;'>ITINERANTE</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'><?php echo e($Itinerante); ?></td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'><?php echo e($CodigoOfertaFlexible); ?></td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>EXTRAMURAL</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'><?php echo e($LugarAtencionExtramural); ?></td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>REFERENCIA</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'><?php echo e($AtencionReferencia); ?></td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'><?php echo e($ReferenciaOrigenCodigo); ?></td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'><?php echo e($ReferenciaOrigenNombre); ?></td>
        <td colspan="1" class="bbr" rowspan="2" style='font-size: 11pt; padding: 1px;'><?php echo e($ReferenciaOrigenNumero); ?></td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style = 'width: 100px; font-weight: bold !important'>OFERTA FLEXIBLE</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'><?php echo e($OfertaFlexible); ?></td>
        <!-- <td colspan="1" class="bbr"></td> -->
        <td colspan="2" class="bbr"></td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>EMERGENCIA</td>
        <td colspan="1" class="bbr" width="20px" style='font-size: 11pt; padding: 1px;'><?php echo e($AtencionEmergencia); ?></td>
        <!-- <td colspan="1" class="bbr"></td>
        <td colspan="1" class="bbr"></td>
        <td colspan="1" class="bbr"></td> -->
    </tr>
</table><?php /**PATH D:\developer\laravel\pakamuros\Modules/SISPRO\Resources/views/fua/fua1.blade.php ENDPATH**/ ?>