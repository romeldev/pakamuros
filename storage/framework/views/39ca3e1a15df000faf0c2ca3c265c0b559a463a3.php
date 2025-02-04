<?php
    $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
    $getValue = function ($codigo) use ($datosGenerales) {
        return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
    };

    $nombre = $getValue('NOMBRE');
    $ruc = $getValue('RUC_EESS');
    $direccion = $getValue('DIRECCION');
    $telefono = $getValue('TELEFONO');

    $logoHospital = logoHospital('base64');
?>


<body>
    <header>
        <table width="100%">
            <tr class="">
                <td width="15%" rowspan="3" class="border-none">
                    <?php if($logoHospital): ?>
                        <img src="<?php echo e($logoHospital); ?>" alt="Logo" style="width: 100px; height: 60px;">
                    <?php endif; ?>


                </td>
                <td width="70%" class="text-center border-none" >
                    <strong class="title"><?php echo e($nombre); ?></strong> <br>
                    <span class="">TELÉFONO: <?php echo e($telefono); ?></span>
                    <span class="">| RUC: <?php echo e($ruc); ?></span> <br>
                    <span class=""><?php echo e($direccion); ?></span> <br>
                </td>
                <td width="15%" class="border-none mr-0">
                    <span><?php echo e(date('d-m-Y')); ?></span> <br>
                    <span><?php echo e(date('H:i A')); ?></span> <br>
                    <span>{PAGENO} de {nbpg}</span>
                </td>
            </tr>
        </table>
    </header>

</body>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Farmacia\Resources/views/layouts/oficio/header.blade.php ENDPATH**/ ?>