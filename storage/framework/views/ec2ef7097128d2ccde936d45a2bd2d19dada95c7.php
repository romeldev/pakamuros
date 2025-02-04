

<?php $__env->startSection('content'); ?>
<?php
    $datosGenerales = parametroClass()::where('Tipo', 'DATOS_GENERALES')->get();
    $nombre = $datosGenerales->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
    $direccion = $datosGenerales->firstWhere('Codigo', 'DIRECCION')->ValorTexto;
    $telefono = $datosGenerales->firstWhere('Codigo', 'TELEFONO')->ValorTexto;
    $ruc = $datosGenerales->firstWhere('Codigo', 'RUC_EESS')->ValorTexto;

    $logoHospital = logoHospital('base64');
    $logoRegion = logoRegion('base64');
?>
    <table width="100%">
        <tr>
            <td width="100px" class="text-center">
                <img src="<?php echo e($logoHospital); ?>" alt="logo" height="100px">
            </td>
            <td class="text-center">
                <span><?php echo e($nombre); ?></span> <br>
                <span><?php echo e($direccion); ?></span> <br>
                <span>TEL: <?php echo e($telefono); ?></span> <br>
                <span>RUC: <?php echo e($ruc); ?></span> <br>
            </td>
            <td width="100px" class="text-center">
                <img src="<?php echo e($logoRegion); ?>" alt="logo" height="100px">
            </td>
        </tr>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emergencia::layouts.bootstrap', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\developer\laravel\pakamuros\resources\views/reports/common/header.blade.php ENDPATH**/ ?>