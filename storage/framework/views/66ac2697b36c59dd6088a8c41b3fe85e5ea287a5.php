<?php
    // $texto = $esManual? '&nbsp;<br>&nbsp;<br>&nbsp;<br>&nbsp;': '';
    $texto = $fua->Observacion?? '&nbsp;<br>&nbsp;<br>&nbsp;<br>&nbsp;'
?>
<table >
    <tr class="table-manual"> 
        <td colspan="1" class="bbrl bt bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>
            OBSERVACIONES
        </td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl "  class="table-manual" style=' font-size: 8pt; '>
            <?php echo $texto; ?>

        </td>
    </tr>
</table><?php /**PATH D:\developer\laravel\pakamuros\Modules/SISPRO\Resources/views/fua/fua14.blade.php ENDPATH**/ ?>