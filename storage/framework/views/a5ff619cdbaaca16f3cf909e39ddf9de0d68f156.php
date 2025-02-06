<html>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">

<body>
    <?php
        $orden = needle($solicitud);
    ?>
    <table width="100%">
        <tr>
            <td colspan="6" class="title text-center"> <strong> SOLICITUD DE HOSPITALIZACIÓN </strong></td>
        </tr>
        <tr>
            <td width="14%"><strong>PACIENTE:</strong></td>
            <td colspan="3"><?php echo e($orden->Paciente); ?></td>
            <td width="18%"><strong>N° HISTORIA:</strong></td>
            <td width="15%"><?php echo e($orden->NroDocumento); ?></td>
        </tr>
        <tr>
            <td><strong>DOMICILIO:</strong></td>
            <td colspan="3"> <?php echo e($orden->DireccionDomicilio); ?></td>
            <td><strong>EDAD:</strong></td>
            <td> <?php echo e($orden->EdadText); ?></td>
        </tr>
        <tr>
            <td><strong>CONS. ORIGEN:</strong></td>
            <td colspan="3"><?php echo e($orden->Servicio); ?></td>
            <td><strong>SEXO:</strong></td>
            <td><?php echo e($orden->Sexo); ?></td>
        </tr>
        <tr>
            <td><strong>CONS. DESTINO:</strong></td>
            <td colspan="3"> <?php echo e($orden->ServDest); ?> </td>
            <td><strong>FINANCIAMIENTO:</strong></td>
            <td><?php echo e($orden->FuenteFinanciamiento); ?></td>
        </tr>
        <tr>
            <td><strong>FECHA HOSP.:</strong></td>
            <td colspan="3"><?php echo e($orden->HospDate ? \Carbon\Carbon::parse($orden->HospDate)->format('d/m/Y H:i') : ''); ?></td>
            <td><strong>FECHA CIRUGÍA:</strong></td>
            <td><?php echo e($orden->FechaEstimadaQx ? \Carbon\Carbon::parse($orden->FechaEstimadaQx)->format('d/m/Y') : ''); ?></td>
        </tr>
        <tr>
            <td><strong>RESPONSABLE:</strong></td>
            <td colspan="3"> <?php echo e($orden->Apoderado); ?> </td>
            <td><strong>TELÉFONO:</strong></td>
            <td> <?php echo e($orden->TelefonoApoderado); ?> </td>
        </tr>
    </table>
    <br>
    <table width="100%">
        <thead>
            <tr>
                <td colspan="3" class="title text-left text-bold">DIAGNÓSTICOS</td>
            </tr>
            <tr class="table-border">
                <th width="5%">#</th>
                <th width="10%">CIE10</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $orden->Diagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="text-center"><?php echo e($loop->iteration); ?></td>
                    <td class="text-center"><?php echo e($detalle->CodigoCIE10); ?></td>
                    <td><?php echo e($detalle->Descripcion); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

</body>

</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Reporte\Resources/views/solicitud-hosp/index.blade.php ENDPATH**/ ?>