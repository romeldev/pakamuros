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
    // dd([
    //     'nombre' => $nombre,
    //     'ruc' => $ruc,
    //     'direccion' => $direccion,
    //     'telefono' => $telefono,
    // ]);
?>

<div class="text-center">

    <?php if($logoHospital): ?>
    
    

        <img src="<?php echo e($logoHospital); ?>" alt="Logo" style="width: 100px; height: 100px;">
    <?php endif; ?>

    <div class="text-bold"><?php echo e($nombre); ?></div>
    <div style="font-size: 12px;">RUC: <?php echo e($ruc); ?></div>
    <div style="font-size: 12px;"><?php echo e($direccion); ?></div>
    <div style="font-size: 12px;">TEL: <?php echo e($telefono); ?></div>
</div>

<?php /**PATH C:\laragon\www\pakamuros\Modules/ConsultaExterna\Resources/views/reports/atencion/encabezado.blade.php ENDPATH**/ ?>