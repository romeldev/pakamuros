

<?php $__env->startSection('content'); ?>
    <h2 class="text-center mt-6 mb-n2">
        <strong>PAQUETE</strong>
    </h2>
    <table width="100%" class="text-center">
        <tr>
            <td width="30%" height="25px" class="border-box"><h5><strong>CÓDIGO</strong></h5></td>
            <td width="70%" height="25px" class="border-box"><?php echo e($paquete->Codigo); ?></td>
        </tr>
        <tr>
            <td width="5%" height="25px" class="border-box"><h5><strong>NOMBRE</strong></h5></td>
            <td width="70%" height="25px" class="border-box"><?php echo e($paquete->Descripcion); ?></td>
        </tr>
        <tr>
            <td width="5%" height="25px" class="border-box"><h5><strong>PUNTO DE CARGA</strong></h5></td>
            <td width="70%" height="25px" class="border-box"><?php echo e($paquete->puntoCarga->Descripcion); ?></td>
        </tr>
        
    </table>

    <h3 class="text-center mt-4 mb-2">
        <strong>DETALLES DEL PAQUETE</strong>
    </h3>
    <table width="100%" class="text-center">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="10%">CÓDIGO</th>
                <th width="50%">NOMBRE</th>
                <th width="10%">CANTIDAD</th>
                <th width="15%">PRECIO</th>
                <th width="10%">IMPORTE</th>
            </tr>
        </thead>
        <tbody>
            <?php if($paquete->IdPuntoCarga == 5): ?>
                <?php $__currentLoopData = $paquete->facturacionCatalogoPaquetes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td height="20px" class="border-box"><?php echo e($loop->iteration); ?></td>
                        <td height="20px" class="border-box"><?php echo e($detalle->catalogoBienInsumo->Codigo); ?></td>
                        <td height="20px" class="border-box"><?php echo e($detalle->catalogoBienInsumo->Nombre); ?></td>
                        <td height="20px" class="border-box"><?php echo e($detalle->Cantidad); ?></td>
                        <td height="20px" class="border-box"><?php echo e($detalle->Precio); ?></td>
                        <td height="20px" class="border-box"><?php echo e($detalle->Importe); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <?php $__currentLoopData = $paquete->facturacionCatalogoPaquetes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td height="20px" class="border-box"><?php echo e($loop->iteration); ?></td>
                        <td height="20px" class="border-box"><?php echo e($detalle->catalogoServicio->Codigo); ?></td>
                        <td height="20px" class="border-box"><?php echo e($detalle->catalogoServicio->Nombre); ?></td>
                        <td height="20px" class="border-box"><?php echo e($detalle->Cantidad); ?></td>
                        <td height="20px" class="border-box"><?php echo e($detalle->Precio); ?></td>
                        <td height="20px" class="border-box"><?php echo e($detalle->Importe); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Common\Resources/views/reports/paquete.blade.php ENDPATH**/ ?>