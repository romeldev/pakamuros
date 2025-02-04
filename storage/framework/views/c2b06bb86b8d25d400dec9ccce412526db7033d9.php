<!DOCTYPE html>
<html>
    <?php
    $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
    $getValue = function($codigo) use($datosGenerales) {
        return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
    };
    $nombre =  $getValue('NOMBRE');
    $ruc =  $getValue('RUC_EESS');
    $direccion =  $getValue('DIRECCION');
    $telefono =  $getValue('TELEFONO');
    $logoHospital = logoHospital('base64');
    $logoRegion = logoRegion('base64');
    ?>


<body>
<header>
    <table width="100%">
        <tr class="">
            <td width="15%" rowspan="3" class="border-bottom">
                <?php if($logoHospital): ?>
                    <img src="<?php echo e($logoHospital); ?>" alt="Logo" style="height: 70px;">
                <?php endif; ?>


            </td>
            <td width="70%" class="text-center border-bottom">
                <div class="text-center">
                    <div style="font-size: 18px; font-family: 'Verdana', sans-serif; font-weight: bold;"><?php echo e($nombre); ?></div>
                    <div style="font-size: 11px; font-family: 'Verdana', sans-serif;"><?php echo e($direccion); ?></div>
                    <div style="font-size: 11px; font-family: 'Verdana', sans-serif;">TEL: <?php echo e($telefono); ?></div>
                    <div style="font-size: 11px; font-family: 'Verdana', sans-serif;">RUC: <?php echo e($ruc); ?></div>
                    <div style="font-size: 12px; font-family: 'Verdana', sans-serif;"><b><?php echo e(date('d-m-Y')); ?> - <?php echo e(date('H:i A')); ?></b></div>
                </div>

            </td>
            
            <td width="15%" rowspan="3" class="border-bottom">
                <?php if($logoRegion): ?>
                    <img src="<?php echo e($logoRegion); ?>" alt="Logo" style="height: 70px;">
                <?php endif; ?>
            </td>
        </tr>
    </table>
</header>

</body>
<?php /**PATH C:\laragon\www\pakamuros\resources\views/pdf/common/header_landscape.blade.php ENDPATH**/ ?>