<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Empleados</title>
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
                <td align="center"><b>Apellidos</b></td>
                <td align="center"><b>Nombres</b></td>
                <td align="center"><b>Tipo.Doc</b></td>
                <td align="center"><b>Documento</b></td>
                <td align="center"><b>Condición Trabajo</b></td>
                <td align="center"><b>Tipo Empleado</b></td>
                <td align="center"><b>Colegiatura</b></td>
                <td align="center"><b>RNE</b></td>
                <td align="center"><b>Activo</b></td>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $empleados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empleado): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e(strtoupper($empleado->Apellidos)); ?></td>
                    <td><?php echo e(strtoupper($empleado->Nombres)); ?></td>
                    <td align="center"><?php echo e($empleado->TipoDocumento->Descripcion); ?></td>
                    <td align="center"><?php echo e($empleado->NroDocumento); ?></td>
                    <td><?php echo e($empleado->CondicionEmpleado->Descripcion); ?></td>
                    <td><?php echo e($empleado->TipoEmpleado->Descripcion); ?></td>
                    <td align="center"><?php echo e($empleado->Medico->Colegiatura); ?></td>
                    <td align="center"><?php echo e($empleado->Medico->rne); ?></td>
                    <td align="center"><?php echo e($empleado->esActivo? 'SI': 'NO'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Common\Resources/views/reports/excel/empleados.blade.php ENDPATH**/ ?>