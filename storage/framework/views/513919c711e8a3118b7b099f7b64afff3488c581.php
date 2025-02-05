<!DOCTYPE html>
<html>

<body>
    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php ($header = (object) $items[0]); ?>
        
        <div class="pt-3"><strong>(<?php echo e(collect($items)->sum('Cantidad')); ?>)</strong>
            <?php echo e($header->CodigoUnificado . ' - ' . $header->Nombre); ?></div>
        <table width="100%">
            <thead>
                <tr>
                    <th width="12%">Comprobante</th>
                    <th width="10%">Codigo</th>
                    <th width="54%">Nombre</th>
                    <th width="8%">Cant.</th>
                    <th width="8%">P.Uni.</th>
                    <th width="8%">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ($item = (object) $item); ?>
                    <tr>
                        <td class="border-bottom text-center">
                            <?php echo e($item->NroSerie.'-'.$item->NroDocumento); ?>

                        </td>
                        <td class="border-bottom text-center">
                            <?php echo e($item->CodigoUnificado); ?>

                        </td>
                        <td class="border-bottom text-center">
                            <?php echo e($item->Nombre); ?>

                        </td>
                        <td class="border-bottom text-center">
                            <?php echo e($item->Cantidad); ?>

                        </td>
                        <td class="border-bottom text-center">
                            <?php echo e($item->PrecioUnitario); ?>

                        </td>
                        <td class="border-bottom text-center">
                            <?php echo e($item->Importe); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</body>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Caja\Resources/views/pdf/comprobante_detalle.blade.php ENDPATH**/ ?>