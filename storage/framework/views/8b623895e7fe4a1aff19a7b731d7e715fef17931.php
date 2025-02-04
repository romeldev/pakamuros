<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <!-- Styles -->
    <title></title>
</head>

<body>
    <?php
        $user = auth()->user();
        $canSeeConfidencial = $user->can('Ver examenes confidenciales (Laboratorio)');
    ?>
    <div class="container">
        <?php if($records->count() > 0): ?>
            <?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fecha => $servicios): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="title">>FECHA: <?php echo e($fecha); ?></div>
                <?php $__currentLoopData = $servicios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $servicio => $pacientes): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="title pb-4">>>SERVICIO: <?php echo e($servicio); ?></div>
                    <?php $__currentLoopData = $pacientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hc => $examenes): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $paciente = $examenes[0];
                            $examenes = $examenes->sortByDesc('prioridad')->sortBy('IdExamen');
                            $examenes = $examenes->filter(function ($examen) {
                                return $examen->Pruebas->count() > 0 || strlen($examen->Comentarios) > 0;
                            });
                        ?>
                        <div style="row">
                            <div class="column">
                                <strong>PACIENTE: </strong><?php echo e($paciente->Orden->ApellidosNombres); ?>

                            </div>
                            <div class="column">
                                <strong> N°ARCHIVO: </strong><?php echo e($paciente->Orden->NroHistoriaClinica); ?>

                            </div>
                        </div>
                        <div style="row">
                            <div class="column">
                                <strong><?php echo e(optional($paciente->Orden->Paciente->TipoDocIdentidad)->Descripcion ?? 'DOC.IDENTIDAD'); ?>: </strong><?php echo e($paciente->Orden->NroDocumento); ?>

                            </div>
                            <div class="column">
                                <strong>TELÉFONO: </strong><?php echo e($paciente->Orden->Paciente->Telefono); ?>

                            </div>
                        </div>
                        <?php $__currentLoopData = $examenes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $examen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            
                            <?php if($examen->Plantilla->confidencial && !$canSeeConfidencial): ?>
                                <table class="full-width mb-10 table-breaker">
                                    <tr class="confidencial">
                                        <td class="border-box" style="font-size: 10px;">
                                            <strong>RESULTADOS CONFIDENCIALES, NO TIENE PERMISOS PARA VER EXAMENES CONFIDENCIALES</strong>
                                        </td>
                                    </tr>
                                </table>
                            <?php else: ?>
                                <table class="full-width mb-10 table-breaker">
                                    <thead>
                                        <tr class="border-box examen">
                                            <th class="border-box" colspan="3"><?php echo e($examen->Descripcion); ?></th>
                                        </tr>
                                        <tr class="border-box">
                                            <th class="border-box" width="33%">Prueba</th>
                                            <th class="border-box" width="34%">Resultado</th>
                                            <th class="border-box" width="33%">Valor Ref.</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-box">
                                        <?php
                                            $pruebas = $examen->Pruebas->sortBy('prioridad');
                                        ?>
                                        <?php $__currentLoopData = $pruebas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $prueba): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr class="border-box">
                                                <td class="border-box" style="font-size: 10px;">
                                                    <?php echo e($prueba->Descripcion); ?>

                                                </td>
                                                <td class="border-box text-center" style="font-size: 10px;">
                                                    <strong><?php echo e($prueba->Resultado); ?></strong>
                                                </td>
                                                <td class="border-box text-center" style="font-size: 10px;">
                                                    <?php echo e($prueba->valorReferencialFormateado()); ?>

                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(strlen($examen->Comentarios) > 0): ?>
                                            <tr>
                                                <td class="border-box" colspan="3">
                                                    <strong>Comentarios:</strong>
                                                    <?php echo e($examen->Comentarios); ?>

                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <table>
                <tbody class="border-box">
                    <tr class="border-box">
                        <td class="border-box" style="font-size: 10px;" colspan="3">
                            No se encontraron resultados con los parametros de busqueda ingresados</td>
                    </tr>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</body>

</html>
<style>
    .confidencial {
        background-color: #a9a8a8;
    }

    .examen {
        background-color: #bdd8ff;
    }

    .tbl-breaker {
        page-break-inside: auto !important;
        /*page-break-inside:auto;*/
    }
</style>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Laboratorio\Resources/views/reports/pdf/orden/reports/laboratorioInmunologia.blade.php ENDPATH**/ ?>