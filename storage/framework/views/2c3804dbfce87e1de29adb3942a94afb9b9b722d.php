<?php
    $responsable = $fua->FuaResponsable;
    $ResponsableDni = $responsable->NumeroDocumento;
    $ResponsableNombre = $responsable->Empleado->ApellidosNombres;
    $ResponsableColegiatura = $responsable->Colegiatura;
    $ResponsableTipoPersonal = $responsable->IdTipoPersonal;
    $ResponsableRne = $responsable->Rne;

    $ResponsableEgresado = $responsable->EsEgresado===0? 'X': null;
    
    $ResponsableEspecialidad = $responsable->Especialidad->Descripcion;


    if($esManual) {
        // espacio en blanco para html
        $ResponsableDni = null;
        $ResponsableNombre = "&nbsp;";
        $ResponsableColegiatura = null;
        $ResponsableTipoPersonal = null;
        $ResponsableEspecialidad = null;
        $ResponsableRne = null;
        $ResponsableEgresado = null;
    }
?>

<table>
    
    <tr>
        <td colspan="1" width=""></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="%"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="5%"></td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark bt" style=' font-weight: bold !important; padding: 1px;'>N° DE DNI</td>
        <td colspan="5" class="bbr bold dark bt" style=' font-weight: bold !important; padding: 1px;'>NOMBRE DEL RESPONSABLE DE LA ATENCION</td>
        <td colspan="2" class="bbr bold dark bt" style=' font-weight: bold !important;' width="100">N° DE COLEGIATURA</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl" style='font-size: 8pt; padding: 1px;'><?php echo e($ResponsableDni); ?></td>
        <td colspan="5" class="bbr" style='font-size: 8pt; padding: 1px;'><?php echo $ResponsableNombre; ?></td>
        <td colspan="2" class="bbr" style='font-size: 8pt, padding: 1px;'><?php echo e($ResponsableColegiatura); ?></td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>RESPONSABLE DE LA ATENCIÓN</td>
        <td colspan="1" class="bbr" style='font-size: 8pt; padding: 1px;'><?php echo e($ResponsableTipoPersonal); ?></td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>ESPECIALIDAD</td>
        <td colspan="1" class="bbr" style="width: 200px !important; font-size: 6px; font-weight: bold !important;" >
            <?php echo e($ResponsableEspecialidad); ?>

        </td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px; '>N° RNE</td>
        <td colspan="1" class="bbr" style='font-size: 8pt; padding: 1px;'><?php echo e($ResponsableRne); ?></td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>EGRESADO</td>
        <td colspan="1" class="bbr wx" style='font-size: 8pt; padding: 1px;'><?php echo e($ResponsableEgresado); ?></td>
    </tr>
    <tr>
        <td colspan="12" class="bl br bb bt">
            1. MÉDICO
            2. FARMACEUTICO
            3. CIRUJANO DENTISTA
            4. BIÓLOGO
            5. OBSTETRIZ
            6. ENFERMERÍA
            7. TRABAJADORA SOCIAL
            8. PSICOLOGA
            9. TECNOLOGO MÉDICO
            10. NUTRICIÓN
            11. TÉCNICO ENFERMERÍA
            12. AUXILIAR DE ENFERMERÍA
            13. OTRO
        </td>
    </tr>
</table><?php /**PATH D:\developer\laravel\pakamuros\Modules/SISPRO\Resources/views/fua/fua8.blade.php ENDPATH**/ ?>