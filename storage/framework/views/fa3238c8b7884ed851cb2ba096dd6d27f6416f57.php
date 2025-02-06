<html>

<body>
    <?php
        $orden = needle($orden);
    ?>
    <table width="100%">
        <tr>
            <td colspan="6" class="title text-center"> <strong> SOLICITUD DE HOSPITALIZACIÓN DE CONSULTA EXTERNA A LOS
                    SERVICIOS DE ASISTENCIAL Y EMERGENCIA </strong></td>
        </tr>
        <tr>
            <td width="14%"><strong>PACIENTE:</strong></td>
            <td colspan="3"><?php echo e($orden->Paciente); ?></td>
            <td width="15%"><strong><?php echo e($orden->TipoIdentidad); ?>:</strong></td>
            <td width="15%"><?php echo e($orden->NroDocumento); ?></td>
        </tr>
        <tr>
            <td><strong>DIR.DOMICILIO:</strong></td>
            <td colspan="3"> <?php echo e($orden->DireccionDomicilio); ?></td>
            <td><strong>EDAD:</strong></td>
            <td> <?php echo e($orden->EdadText); ?></td>
        </tr>
        <tr>
            <td><strong>SERV.ORIGEN:</strong></td>
            <td colspan="5"><?php echo e($orden->Servicio); ?></td>
        </tr>
        <tr>
            <td><strong>SERV.DESTINO:</strong></td>
            <td colspan="5"> <?php echo e($orden->ServDest); ?> </td>
        </tr>
        <tr>
            <td><strong>FECHA HOSP.:</strong></td>
            <td colspan="3"><?php echo e($orden->HospDate); ?></td>
            <td><strong>FECHA CIRUGIA:</strong></td>
            <td><?php echo e($orden->FechaEstimadaQx); ?></td>
        </tr>
        <tr>
            <td><strong>APODERADO:</strong></td>
            <td colspan="3"> <?php echo e($orden->Apoderado); ?> </td>
            <td><strong>TELEFONO:</strong></td>
            <td> <?php echo e($orden->TelefonoApoderado); ?> </td>
        </tr>
    </table>
    <table width="100%">
        <thead>
            <tr>
                <td colspan="3" class="title text-left">DIAGNOSTICOS</td>
            </tr>
            <tr>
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
    <table width="100%">
        <tr>
            <td width="60%" class="height-45"></td>
            <td width="30%"></td>
        </tr>
        <tr>
            <td></td>
            <td class="border-top dotted text-center"><?php echo e($orden->Especialista); ?></td>
        </tr>
        <tr>
            <td></td>
            <td class="text-center">FIRMA Y SELLO</td>
        </tr>
    </table>
</body>

</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Hospitalizacion\Resources/views/pdf/orden.blade.php ENDPATH**/ ?>