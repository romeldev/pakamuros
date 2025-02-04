


<?php $__env->startSection('content'); ?>

    <?php echo $__env->make('pdf.common.header_ticket', ['logo' => false], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <style>
        .tr-border-bottom td {
            border-bottom: 1px dotted;
        }
        .tr-border-top td {
            border-top: 1px dotted;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
    </style>

    <br>

    <table border="0" class="table" style="border-collapse: collapse;" >
        <thead>
            <tr class="tr-border-top tr-border-bottom">
                <td colspan="4" class="text-center text-bold">
                    INGRESO #<?php echo e($ingreso->IdIngreso); ?>

                </td>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td class="text-bold width-80">SERVICIO:</td>
                <td colspan="3"><?php echo e($ingreso->servicioTriaje->Nombre); ?></td>
            </tr>
            <tr>
                <td class="text-bold width-80">ORIGEN:</td>
                <td colspan="3"><?php echo e($ingreso->origenAtencion->Descripcion); ?></td>
            </tr>
            <tr>
                <td class="text-bold width-80">PACIENTE:</td>
                <td colspan="3"><?php echo e($ingreso->ApellidosNombres); ?></td>
            </tr>
            <tr>
                <td class="text-bold width-80">
                    <?php echo e($ingreso->DocIdentidad->Descripcion); ?>

                </td>
                <td colspan="3"><?php echo e($ingreso->NroDocumento?? 'S/N'); ?></td>
            </tr>
            <tr>
                <td class="text-bold width-80">EDAD:</td>
                <td><?php echo e($ingreso->EdadDescripcion); ?></td>
                <td class="text-bold text-right width-80">SEXO:</td>
                <td><?php echo e($ingreso->TipoSexo->Descripcion); ?></td>
            </tr>
            <tr class="tr-border-bottom">
                <td class="text-bold width-80">FECHA:</td>
                <td colspan="3"><?php echo e($ingreso->FechaCreacion->format('d/m/Y h:i A')); ?></td>
            </tr>

            <tr class="tr-border-top">
                <td colspan="4" class="text-right">
                    Usuario: <?php echo e(ucfirst(auth()->user()->Usuario)); ?>

                </td>
            </tr>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emergencia::layouts.simple-ticket', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/tickets/ingreso.blade.php ENDPATH**/ ?>