<?php

    // 0	Sin Destino
    // 1	Alta
    // 2	Citado
    // 3	Ref. Emergencia
    // 4	Ref. Consulta Externa
    // 5	Ref. Apoyo al Diax
    // 6	Contrarreferido
    // 7	Fallecido
    // 8	Hospitalizado
    // 11	Corte Administrativo

    $destinoAlta = $fua->IdDestinoAsegurado==1 ? 'X' : '';
    $destinoCita = $fua->IdDestinoAsegurado==2 ? 'X' : '';
    $destinoHosp = $fua->IdDestinoAsegurado==8 ? 'X' : '';

    $destinoRefEmergencia = $fua->IdDestinoAsegurado==3 ? 'X' : '';
    $destinoRefCe = $fua->IdDestinoAsegurado==4 ? 'X' : '';
    $destinoRefApoyoDx = $fua->IdDestinoAsegurado==5 ? 'X' : '';

    $destinoContraReferido = $fua->IdDestinoAsegurado==6 ? 'X' : '';
    $destinoFallecido = $fua->IdDestinoAsegurado==7 ? 'X' : '';
    $destinoCorteAdmin = $fua->IdDestinoAsegurado==11 ? 'X' : '';

    $DestinoRefNumero = $fua->DestinoRefNumero;
    $DestinoRefRenaes = $fua->DestinoRefRenaes;
    $DestinoRefEstab = $fua->DestinoRefEstab->Nombre;
?>

<table>
    <tr>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
    </tr>
    <tr>
        <td colspan="111" class="bbrl bold dark bt" style='font-weight: bold !important;'>DESTINO DEL ASEGURADO</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" rowspan="2" style='font-weight: bold !important;'>ALTA</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'><?php echo e($destinoAlta); ?></td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>CITA</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'><?php echo e($destinoCita); ?></td>
        <td colspan="2" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'> HOSPITALIZACION</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'><?php echo e($destinoHosp); ?></td>
        <td colspan="6" class="bbr bold dark" style='font-weight: bold !important;'>REFERIDO</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>CONTRA REFERIDO</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'><?php echo e($destinoContraReferido); ?></td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>FALLECIDO</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'><?php echo e($destinoFallecido); ?></td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>CORTE ADMINIS.</td>
        <td colspan="1" class="bbr wx" rowspan="2" style='font-size: 11pt; padding: 1px;'><?php echo e($destinoCorteAdmin); ?></td>
    </tr>
    <tr>
        <!-- <td colspan="1" class="bbrl">ALTA</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="1" class="bbr">CITA</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="2" class="bbr">HOSPITALIZACION</td>
        <td colspan="1" class="bbr">X</td> -->
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>EMERGENCIA</td>
        <td colspan="1" class="bbr wx" style='font-size: 11pt; padding: 1px;'><?php echo e($destinoRefEmergencia); ?></td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>CONSULTA EXTERNA</td>
        <td colspan="1" class="bbr wx" style='font-size: 11pt; padding: 1px;'><?php echo e($destinoRefCe); ?></td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>APOYO AL DIAGNÓSTICO</td>
        <td colspan="1" class="bbr wx" style='font-size: 11pt; padding: 1px;'><?php echo e($destinoRefApoyoDx); ?></td>
        <!-- <td colspan="1" class="bbr">CONTRA REFERIDO</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="1" class="bbr">FALLECIDO</td>
        <td colspan="1" class="bbr">X</td>
        <td colspan="1" class="bbr">CORTE ADMINIS.</td>
        <td colspan="1" class="bbr">X</td> -->
    </tr>

    <tr>
        <td colspan="111" class="bbrl bold dark" style='font-weight: bold !important;'>SE REFIERE / CONTRAREFIERE A:</td>
    </tr>
    <tr>
        <td colspan="5" class="bbrl bold dark" style='font-weight: bold !important;'>CÓDIGO RENAES DE LA IPRESS</td>
        <td colspan="11" class="bbr bold dark" style='font-weight: bold !important;'>NOMBRE DE LA IPRESS A LA QUE SE REFIERE / CONTRAREFIERE</td>
        <td colspan="5" class="bbr bold dark" style='font-weight: bold !important;'>HOJA REFER/ CONTRAREF.</td>
    </tr>

    <?php if($esManual): ?>
        <tr>
            <td colspan="5" class="bbrl" style='font-size: 11pt; padding: 1px;'>&nbsp;</td>
            <td colspan="11" class="bbr" style='font-size: 11pt; padding: 1px;'>&nbsp;</td>
            <td colspan="5" class="bbr" style='font-size: 11pt; padding: 1px;'>&nbsp;</td>
        </tr>
    <?php else: ?>
        <tr>
            <td colspan="5" class="bbrl" style='font-size: 11pt; padding: 1px;'><?php echo e($DestinoRefRenaes); ?></td>
            <td colspan="11" class="bbr" style='font-size: 11pt; padding: 1px;'><?php echo e($DestinoRefEstab); ?></td>
            <td colspan="5" class="bbr" style='font-size: 11pt; padding: 1px;'><?php echo e($DestinoRefNumero); ?></td>
        </tr>
    <?php endif; ?>
</table><?php /**PATH D:\developer\laravel\pakamuros\Modules/SISPRO\Resources/views/fua/fua4.blade.php ENDPATH**/ ?>