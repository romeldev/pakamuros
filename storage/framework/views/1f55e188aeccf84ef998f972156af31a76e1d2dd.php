<!DOCTYPE html>
<html lang="es">

<body>
    <!--<watermarkimage src="<?php echo e(public_path('img/hosp-svg.jpg')); ?>" alpha="0.1" size="140,80" />-->
    <?php
        $num = 0;
        $area = null;
        $paciente = App\Models\Paciente::parametros($orden->IdOrdenLaboratorio);
    ?>
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $examenes): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $examenes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $examen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                if ($area === $key) {
                    $num++;
                } else {
                    $num = 0;
                }
                if ($area === null) {
                    $area = $key;
                } elseif ($area != $key) {
                    $area = $key;
                }
            ?>
            <table class="mt-10" style="border: none!important;" width="100%">
                
                <thead>
                    <?php if($num === 0): ?>
                        <tr width='100%'>
                            <th colspan="4" width="100%" class="text-center title-2">
                                <div class="title-2"><?php echo e($key); ?></div>
                            </th>
                        </tr>
                    <?php endif; ?>
                    <?php if($examen->child): ?>
                        <tr width='100%'>
                            <th colspan="4" class="border-top-bottom text-center">
                                <div class="title"><?php echo e($examen->Descripcion); ?></div>
                            </th>
                        </tr>
                    <?php else: ?>
                        <tr width='100%'>
                            <th colspan="4" class="border-top-bottom text-center">
                                <div class="title-3"><?php echo e($examen->Descripcion); ?></div>
                            </th>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <th colspan="2" class="border-top-bottom text-left">
                            <div>Fecha y hora de toma de prueba:
                                <?php if($examen->FechaTomaPrueba && $examen->child): ?>
                                    <?php echo e($examen->FechaTomaPrueba); ?>

                                <?php endif; ?>
                                <?php if($examen->HoraTomaPrueba && $examen->child): ?>
                                    <?php echo e(date('h:i A', strtotime($examen->HoraTomaPrueba))); ?>

                                <?php endif; ?>
                            </div>
                        </th>
                        <?php if($examen->TipoMuestra && $examen->child): ?>
                            <th colspan="2" class="border-top-bottom text-left">
                                <div>Tipo de muestra:
                                    <?php echo e($examen->TipoMuestra); ?>

                                </div>
                            </th>
                        <?php endif; ?>
                    </tr>
                    <?php if($examen->child): ?>
                        <tr class="border-box">
                            <th class="border-box text-left" width="25%">Descripción</th>
                            <th class="border-box text-left">Resultado</th>
                            <th class="border-box text-left">Medida</th>
                            <th width='25%' class="border-box text-left">Valor Ref.</th>
                        </tr>
                    <?php endif; ?>
                </thead>
                <?php if($examen->child): ?>
                    <tbody class="with-border">
                        <?php $__currentLoopData = $examen->pruebas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prueba): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="<?php echo e($prueba->validarResultado($paciente)); ?> border-box">
                                <td class="border-box text-left"><?php echo e($prueba->Descripcion); ?></td>
                                <td class="border-box text-left"><?php echo e($prueba->Resultado); ?></td>
                                <td class="border-box text-left"><?php echo e($prueba->Medida); ?></td>
                                <td class="border-box text-left"><?php echo e($prueba->valorReferencialFormateado()); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($examen->child): ?>
                            <tr class="border-box text-left">
                                <td class="border-box text-left">
                                    Interpretación/Comentarios:
                                </td>
                                <td colspan="3" class="border-box text-left wrap">
                                    <?php echo e($examen->Comentarios); ?>

                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php if($examen->valido->IdEmpleado != null): ?>
                            <tr>
                                <th colspan="2" class="border-top-bottom text-left">
                                    <div>
                                        <?php echo e('VALIDADO POR: ' . $examen->valido->FullName); ?>

                                    </div>
                                </th>
                                <th colspan="2" class="border-top-bottom text-left">
                                    <?php if($examen->HoraValidacion != null): ?>
                                        <div>
                                            <?php echo e('Validado el: ' . $examen->FechaValidacion . ' ' . date('h:i A', strtotime($examen->HoraValidacion))); ?>

                                        </div>
                                    <?php endif; ?>
                                </th>
                            </tr>
                        <?php endif; ?>
                        <?php if($examen->verifico->IdEmpleado != null): ?>
                            <tr>
                                <th colspan="2" class="border-top-bottom text-left">
                                    <div>
                                        <?php echo e('VERIFICADO POR: ' . $examen->verifico->FullName); ?>

                                    </div>
                                </th>
                                <th colspan="2" class="border-top-bottom text-left">
                                    <?php if($examen->FechaVerificacion != null): ?>
                                        <div>
                                            <?php echo e('VERIFICADO EL: ' . $examen->FechaVerificacion); ?>

                                        </div>
                                    <?php endif; ?>
                                </th>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                <?php else: ?>
                    <?php
                        $subExamenes = $examen->subexamenes;
                    ?>
                    <?php $__currentLoopData = $subExamenes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subexamen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <th colspan="4">
                                <table width='100%' class="table-unbreaker">
                                    <thead>
                                        <tr width='100%'>
                                            <th colspan="4" class="border-top-bottom text-center">
                                                <div class="title"><?php echo e($subexamen->Descripcion); ?></div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="2" class="border-top-bottom  text-left">
                                                <div>Fecha y hora de toma de prueba:
                                                    <?php if($subexamen->FechaTomaPrueba && $subexamen->child): ?>
                                                        <?php echo e($subexamen->FechaTomaPrueba); ?>

                                                    <?php endif; ?>
                                                    <?php if($subexamen->HoraTomaPrueba && $subexamen->child): ?>
                                                        <?php echo e(date('h:i A', strtotime($subexamen->HoraTomaPrueba))); ?>

                                                    <?php endif; ?>
                                                </div>
                                            </th>
                                            <?php if($subexamen->TipoMuestra && $subexamen->child): ?>
                                                <th colspan="2" class="border-top-bottom  text-left">
                                                    <div>Tipo de muestra:
                                                        <?php echo e($subexamen->TipoMuestra); ?>

                                                    </div>
                                                </th>
                                            <?php endif; ?>
                                        </tr>
                                        <?php if($subexamen->child): ?>
                                            <tr class="border-box">
                                                <th class="border-box" width="25%">Descripción</th>
                                                <th class="border-box">Resultado</th>
                                                <th class="border-box">Medida</th>
                                                <th width='25%' class="border-box">Valor Ref.</th>
                                            </tr>
                                        <?php endif; ?>
                                    </thead>
                                    <tbody class="border-box">
                                        <?php $__currentLoopData = $subexamen->pruebas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prueba): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr class="<?php echo e($prueba->validarResultado($paciente)); ?> border-box">
                                                <td class="border-box"><?php echo e($prueba->Descripcion); ?></td>
                                                <td class="border-box"><?php echo e($prueba->Resultado); ?></td>
                                                <td class="border-box"><?php echo e($prueba->Medida); ?></td>
                                                <td class="border-box"><?php echo e($prueba->valorReferencialFormateado()); ?>

                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($subexamen->child): ?>
                                            <tr class="border-box">
                                                <td class="border-box">
                                                    Interpretación/Comentarios:
                                                </td>
                                                <td colspan="3" class="border-box wrap">
                                                    <?php echo e($subexamen->Comentarios); ?>

                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                        <?php if($subexamen->empleadoValido != null): ?>
                                            <tr>
                                                <th colspan="2" class="border-top-bottom  text-left">
                                                    <div>
                                                        <?php echo e('VALIDADO POR: ' . $subexamen->empleadoValido->ApellidoPaterno . ' ' . $subexamen->empleadoValido->ApellidoMaterno . ' ' . $subexamen->empleadoValido->Nombres); ?>

                                                    </div>
                                                </th>
                                                <th colspan="2" class="border-top-bottom  text-left">
                                                    <?php if($subexamen->HoraValidacion != null): ?>
                                                        <div>
                                                            <?php echo e('Validado el: ' . $subexamen->FechaValidacion . ' ' . date('h:i A', strtotime($subexamen->HoraValidacion))); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                </th>
                                            </tr>
                                        <?php endif; ?>
                                        <?php if($subexamen->empleadoVerifico != null): ?>
                                            <tr>
                                                <th colspan="2" class="border-top-bottom  text-left">
                                                    <div>
                                                        <?php echo e('VERIFICADO POR: ' . $subexamen->empleadoVerifico->ApellidoPaterno . ' ' . $subexamen->empleadoVerifico->ApellidoMaterno . ' ' . $subexamen->empleadoVerifico->Nombres); ?>

                                                    </div>
                                                </th>
                                                <th colspan="2" class="border-top-bottom  text-left">
                                                    <?php if($subexamen->FechaVerificacion != null): ?>
                                                        <div>
                                                            <?php echo e('VERIFICADO EL: ' . $subexamen->FechaVerificacion); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                </th>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </th>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </table>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</body>

</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Laboratorio\Resources/views/reports/pdf/orden/exportarResultadoPorAreaMPDF.blade.php ENDPATH**/ ?>