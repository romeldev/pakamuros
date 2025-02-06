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
            <tr>

                <td width="15%" rowspan="3" class="border-bottom">
                    <img src="<?php echo e(asset(isset($logoHospital) ? $logoHospital : 'img/logo/escudo.png')); ?>" alt=""
                        style="width: 125px; height: 60px;"><!-- 65 60 -->
                </td>
                <td width="70%" class="text-center border-bottom">
                    <strong  class="title"><?php echo e($nombre); ?></strong> <br>
                    <span>RUC: <?php echo e($ruc); ?></span> <br>
                    <span><?php echo e($direccion); ?></span> <br>
                    <span>TELF: <?php echo e($telefono); ?></span> <br>
                    <span><?php echo e(isset($departamento) ? $departamento : ''); ?></span> <br>
                    <span><?php echo e(isset($servicio) ? $servicio : ''); ?></span>
                </td>
                <td width="15%" class="border-bottom mr-0">
                    <img src="<?php echo e(asset(isset($img_2) ? $img_2 : $logoRegion )); ?> " alt=""
                        style="width: 80px; height: 60px;">
                </td>
            </tr>
        </table>
    </header>

</body>
<?php /**PATH C:\laragon\www\pakamuros\resources\views/pdf/common/header_landscape_v2.blade.php ENDPATH**/ ?>