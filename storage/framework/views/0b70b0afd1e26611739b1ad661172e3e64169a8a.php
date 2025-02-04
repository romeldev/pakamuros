<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    
</head>

<body>
    <table width="100%">
        <tr>
            <td width="10%" class="text-center">
                
                <img src="<?php echo e(imgInLine('img/logo-minsa.png')); ?>" alt="" width="150px">
            </td>
            <td class="text-center">
                <span>FORMATO ICI PECOSEO</span> <br>
                <strong>FILTROS:
                    Almacen: <?php echo e($meta['almacen']); ?>

                    F.Movimiento: (<?php echo e($meta['fechaIni']); ?> al <?php echo e($meta['fechaFin']); ?>)
                </strong> <br>
                <?php if(isset($meta['insumo'])): ?>
                    <strong>INSUMO: <?php echo e($meta['insumo']); ?></strong>
                <?php endif; ?>
                
            </td>
            <td width="10%" class="text-center">
                
                <img src="<?php echo e(imgInLine('img/logo-sismed.png')); ?>" alt="" width="150px">
            </td>
        </tr>
    </table>
</body>

</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Farmacia\Resources/views/reports/ICIDiarioPecoseo/header.blade.php ENDPATH**/ ?>