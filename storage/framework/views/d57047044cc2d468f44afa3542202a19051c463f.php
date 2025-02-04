<?php
    $rows = $esManual? 6: 6
?>
<table class="table-manual">
    <tr>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="42%"></td>
        <td colspan="1" width="15%"></td>
        <td colspan="1" width="6%"></td>
        <td colspan="1" width="6%"></td>
        <td colspan="1" width="6%"></td>
        <td colspan="1" width="6%"></td>
        <td colspan="1" width="8%"></td>
        <td colspan="1" width="6%"></td>
    </tr>
    <tr>
        <td colspan="9" class="bbrl bt bold dark" style='font-size: 6.3pt; font-weight: bold !important; '>
            SUB COMPONENTE PRESTACIONAL (PROCEDIMIENTOS)
        </td>
    </tr>
    <tr >
        <td colspan="1" class="bbrl bold dark" style=' font-size: 6.3pt; font-weight: bold !important;' >CÓDIGO</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>NOMBRE</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>CARACT</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>IND/PRES</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>EJE/ENTR</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>DX</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>RES</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>N° TICKET</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>PO</td>
    </tr>

    <?php for($i = 0; $i < $rows; $i++): ?>
        <tr>
            <td colspan="1" class="bbrl">&nbsp;</td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
        </tr>
    <?php endfor; ?>
</table><?php /**PATH D:\developer\laravel\pakamuros\Modules/SISPRO\Resources/views/fua/fua13.blade.php ENDPATH**/ ?>