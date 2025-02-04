<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Paquetes</title>
</head>
<body>

    <style>
        .cell {
            background:  #011E7C !important;
            color: white !important
        }
    </style>
    <table width="100%" border="1">
        <thead>
            <tr>
                <td align="center"><b>#</b></td>
                <td align="center"><b>CODIGO</b></td>
                <td align="center"><b>NOMBRE</b></td>
                <td align="center"><b>FECHA CREACION</b></td>
                
                <td align="center"><b>PUNTO CARGA</b></td>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $paquetesData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paquete): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td align="center"><?php echo e($loop->iteration); ?></td>
                    <td align="center"><?php echo e(strtoupper($paquete['Codigo'])); ?></td>
                    <td><?php echo e(strtoupper($paquete['Descripcion'])); ?></td>
                    <td align="center"><?php echo e($paquete['FechaCreacion']); ?></td>
                    
                    <td align="center"><?php echo e($paquete['nombrePuntoCarga']); ?></td>

                    
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Common\Resources/views/reports/excel/paquetes.blade.php ENDPATH**/ ?>