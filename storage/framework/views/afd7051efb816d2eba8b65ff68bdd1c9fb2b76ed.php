<?php
    $CodigoIpress = $fua->IpressRenaes;
?>

<table class="table-manual">
    <tr>
        <td colspan="1" width="50%"></td>
        <td colspan="1" width="20%"></td>
        <td colspan="1" width="15%"></td>
        <td colspan="1" width="15%"></td>
    </tr>
    <tr>
        <td colspan="1" rowspan="2" class="bbrl bt">
            <div class="card dark bold" style=' font-size: 6.3pt; font-weight: bold !important;' >
                TERAPEUTICA, INSUMOS, PROCEDIMIENTOS Y APOYO AL DIAGNÓSTICO
            </div>
        </td>
        <td colspan="3"  class="bbrl bt  bold dark" style=' font-size: 6.3pt; font-weight: bold !important;' >FORMATO DE ATENCION N°</td>
    </tr>

    <tr>
        <!-- <td colspan="1" class="bbrl"></td> -->
        <td colspan="1" class="bbr" style=' font-size: 8pt'><?php echo e($CodigoIpress); ?></td>
        <td colspan="1" class="bbr" style=' font-size: 8pt'><?php echo e($fua->Lote); ?></td>
        <td colspan="1" class="bbr" style=' font-size: 8pt'><?php echo e($fua->Correlativo); ?></td>
    </tr>
</table>

<style>
    .card {
        padding: 5px;
        border-radius: 3px;
        border: 0.5px solid #000;

        margin-right: 20px
    }
</style><?php /**PATH D:\developer\laravel\pakamuros\Modules/SISPRO\Resources/views/fua/fua9.blade.php ENDPATH**/ ?>