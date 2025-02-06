

<?php $__env->startSection('content'); ?>
<?php
    $datosGenerales = parametroClass()::where('Tipo', 'DATOS_GENERALES')->get();
    $nombre = $datosGenerales->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
    $direccion = $datosGenerales->firstWhere('Codigo', 'DIRECCION')->ValorTexto;
    $telefono = $datosGenerales->firstWhere('Codigo', 'TELEFONO')->ValorTexto;
    $ruc = $datosGenerales->firstWhere('Codigo', 'RUC_EESS')->ValorTexto;

?>
    <table width="100%">
        <tr>
            <td>
                
                <img src="<?php echo e(imgInline('img/logo/logo.png')); ?>" alt="logo" height="100px">
            </td>
            <td class="text-right">
                <span><?php echo e($direccion); ?></span> <br>
                <span>TEL: <?php echo e($telefono); ?></span> <br>
                <span>RUC: <?php echo e($ruc); ?></span> <br>
            </td>
        </tr>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emergencia::layouts.bootstrap', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/common/header.blade.php ENDPATH**/ ?>