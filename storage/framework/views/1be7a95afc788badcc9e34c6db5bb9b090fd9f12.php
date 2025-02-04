<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>REPORT - HEADER</title>
    <?php echo cssInline('css/oficio.css'); ?>

</head>
<body>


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
                <img src="<?php echo e($logoHospital); ?>" alt="logo" height="80px">
            </td>
            <td class="text-center">
                <div style="font-size: 18px; font-family: 'Verdana', sans-serif; font-weight: bold;"><strong><?php echo e($nombre); ?></strong></div>
                <div style="font-size: 12px; font-family: 'Verdana', sans-serif;"><?php echo e($direccion); ?></div>
                <div style="font-size: 12px; font-family: 'Verdana', sans-serif;">TEL: <?php echo e($telefono); ?></div>
                <div style="font-size: 12px; font-family: 'Verdana', sans-serif;">RUC: <?php echo e($ruc); ?></div>
            </td>
            <td width="100px" class="text-center">
                <img src="<?php echo e($logoRegion); ?>" alt="logo" height="80px">
            </td>
        </tr>
    </table>
    <div class="line" style="margin-top: 5px;"></div>
<?php $__env->stopSection(); ?>
</body>
</html>

<?php echo $__env->make('emergencia::layouts.bootstrap', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/common/header.blade.php ENDPATH**/ ?>