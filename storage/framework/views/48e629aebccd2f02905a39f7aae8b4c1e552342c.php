<html>

<body>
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
    <header>
        <table width="100%">
            <tr class="">

                <td width="15%" rowspan="3" class="border-bottom">
                    <img src="<?php echo e(asset(isset($logoHospital) ? $logoHospital : 'img/logo/escudo.png')); ?>"
                    height="50px">
                </td>
                <td width="70%" class="text-center border-bottom">
                    <div style="font-size: 12px; font-weight: bold;"><?php echo e($nombre); ?></div>
                    <div><?php echo e($direccion); ?></div>
                    <div>TEL: <?php echo e($telefono); ?></div>
                    <div>RUC: <?php echo e($ruc); ?></div>
                </td>
                <td width="15%" class="border-bottom mr-0">
                    <img src="<?php echo e(asset(isset($img_2) ? $img_2 : $logoRegion )); ?> "
                    height="50px">
                </td>
            </tr>
        </table>
    </header>

</body>
<?php /**PATH C:\laragon\www\pakamuros\resources\views/pdf/common/header.blade.php ENDPATH**/ ?>