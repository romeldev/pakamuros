<?php ($datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get()); ?> 
<?php ($getValue = function($codigo) use($datosGenerales) {
    return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
}); ?>
<?php ($nombre =  $getValue('NOMBRE')); ?>
<?php ($ruc =  $getValue('RUC_EESS')); ?>
<?php ($direccion =  $getValue('DIRECCION')); ?>
<?php ($telefono =  $getValue('TELEFONO')); ?>
<?php ($logoHospital = logoHospital('base64')); ?>

<table width="100%">
    <tr>
        <td class="text-center">
            <?php if($logoHospital): ?>
                <img src="<?php echo e($logoHospital); ?>" alt='Logo' width="70"><br>
            <?php endif; ?>
            <strong class="font-size-12"><?php echo e($nombre); ?></strong> <br>
            <span class="font-size-9">RUC: <?php echo e($ruc); ?></span> <br>
            <span class="font-size-8"><?php echo e($direccion); ?></span> <br>
            <span class="font-size-9">CENTRAL TEL: <?php echo e($telefono); ?></span> <br>            
        </td>
    </tr>
</table>
<?php /**PATH C:\laragon\www\pakamuros\resources\views/pdf/common/header_ticket.blade.php ENDPATH**/ ?>