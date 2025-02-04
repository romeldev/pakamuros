<?php
$fua->load('FuaMedicamentos.Producto');
// $fua->FuaMedicamentos->pop();
?>
<table>
    <tr>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="20%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>

        <td colspan="1" width="5%"></td>
        <td colspan="1" width="20%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
    </tr>
    <tr>
        <td colspan="14" class="bbrl bt bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'  >
            PRODUCTOS FARMACEUTICOS / MEDICAMENTOS
        </td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>CÓDIGO SISMED</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>NOMBRE</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>FF</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>CONCENTR</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>PRES</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>ENTRE</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'> DX</td>

        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>CÓDIGO SISMED</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>NOMBRE</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>FF</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>CONCENTR</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>PRES</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>ENTRE</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>DX</td>
    </tr>

    <?php for($i = 0; $i < $fua->FuaMedicamentos->count(); $i+=2): ?>
        <?php
            $item1 = $fua->FuaMedicamentos->get($i)? $fua->FuaMedicamentos->get($i): null;
            $item2 = $fua->FuaMedicamentos->get($i+1)? $fua->FuaMedicamentos->get($i+1): null;
        ?>
        <tr>
            <td colspan="1" class="bbrl" style=' font-size: 8pt;'><?php echo e($item1? $item1->Codigo: null); ?></td>
            <td colspan="1" class="bbr text-left" style=' font-size: 8pt;'><?php echo e($item1? $item1->Producto->Nombre: null); ?></td>
            <td colspan="1" class="bbr" style=' font-size: 8pt;'><?php echo e($item1? $item1->Producto->FormaFarmaceutica: null); ?></td>
            <td colspan="1" class="bbr" style=' font-size: 8pt;'><?php echo e($item1? $item1->Producto->ConcentracionPresentacion: null); ?></td>
            <td colspan="1" class="bbr" style=' font-size: 8pt;'><?php echo e($item1? $item1->CantidadPrescrita: null); ?></td>
            <td colspan="1" class="bbr" style=' font-size: 8pt;'><?php echo e($item1? ($item1->CantidadEntregada>0? $item1->CantidadEntregada: null): null); ?></td>
            <td colspan="1" class="bbr" style=' font-size: 8pt;'><?php echo e($item1? $item1->NumeroDx: null); ?></td>

            <td colspan="1" class="bbr" style=' font-size: 8pt;'><?php echo e($item2? $item2->Codigo: null); ?></td>
            <td colspan="1" class="bbr text-left" style=' font-size: 8pt;'><?php echo e($item2? $item2->Producto->Nombre: null); ?></td>
            <td colspan="1" class="bbr" style=' font-size: 8pt;'><?php echo e($item2? $item2->Producto->FormaFarmaceutica: null); ?></td>
            <td colspan="1" class="bbr" style=' font-size: 8pt;'><?php echo e($item2? $item2->Producto->ConcentracionPresentacion: null); ?></td>
            <td colspan="1" class="bbr" style=' font-size: 8pt;'><?php echo e($item2? $item2->CantidadPrescrita: null); ?></td>
            <td colspan="1" class="bbr" style=' font-size: 8pt;'><?php echo e($item2? ($item2->CantidadEntregada>0? $item2->CantidadEntregada: null): null); ?></td>
            <td colspan="1" class="bbr" style=' font-size: 8pt;'><?php echo e($item2? $item2->NumeroDx: null); ?></td>
        </tr>
    <?php endfor; ?>

</table><?php /**PATH D:\developer\laravel\pakamuros\Modules/SISPRO\Resources/views/fua/fua10.blade.php ENDPATH**/ ?>