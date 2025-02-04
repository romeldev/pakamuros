

<?php $__env->startSection('content'); ?>
<?php
    // $datosGenerales = parametroClass()::where('Tipo', 'DATOS_GENERALES')->get();
    // $nombre = $datosGenerales->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
    // $direccion = $datosGenerales->firstWhere('Codigo', 'DIRECCION')->ValorTexto;
    // $telefono = $datosGenerales->firstWhere('Codigo', 'TELEFONO')->ValorTexto;
    // $ruc = $datosGenerales->firstWhere('Codigo', 'RUC_EESS')->ValorTexto;
    $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
        $getValue = function($codigo) use($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };
        $nombre =  $getValue('NOMBRE');
        $ruc =  $getValue('RUC_EESS');
        $direccion =  $getValue('DIRECCION');
        $telefono =  $getValue('TELEFONO');
        $logoHospital = logoHospital('base64'); 


?>
<table width="100%">
    <tr>
        <td style="width: 25%; text-align: left;">
            
            <?php if($logoHospital): ?>
            <img src="<?php echo e($logoHospital); ?>" alt="logo" height="100px">
        <?php endif; ?>
        </td>
        <td width="80%" class="title-general text-center">
            <span><?php echo e($nombre); ?></span> <br>
            
            <span>RUC: <?php echo e($ruc); ?></span> <br>
            <span><?php echo e($direccion); ?></span> <br>
        </td>
        <td style="width: 25%; text-align: right;">
            <?php if($logoHospital): ?>
            <img src="<?php echo e($logoHospital); ?>" alt="logo" height="100px">
        <?php endif; ?>
            
        </td>
        
    </tr>
</table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('emergencia::layouts.bootstrap', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Enfermeria\Resources/views/reports/solicitudInsumo/headerViP.blade.php ENDPATH**/ ?>