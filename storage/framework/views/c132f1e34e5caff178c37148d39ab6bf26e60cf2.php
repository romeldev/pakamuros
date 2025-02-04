<html>

<body>
    <table width="100%" class="mt-10">
        <tr width='100%'>
            <th width="100%" class="text-center title-2">
                <div class="title-2"><?php echo e($akey); ?></div>
            </th>
        </tr>
        <tr width='100%'>
            <th class="border-top-bottom text-center">
                <div class="title"><?php echo e($plantilla->Descripcion); ?></div>
            </th>
        </tr>
    </table>
    <?php
        $vowels = ['UROCULTIVO', '(', ')', '-'];
        $num = 0;
    ?>
    <?php $__currentLoopData = $plantilla->childs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ekey => $examen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($examen->clave_e != 10124): ?>
            <table width="100%" class="mt-10">
                <thead>
                    <tr>
                        <th colspan="2" class="sub-title text-left">
                            <?php echo e(str_replace($vowels, '', $examen->Descripcion)); ?>

                        </th>
                    </tr>
                    <tr>
                        <th class="text-left border-top-bottom">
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
                            <th class="text-left border-top-bottom">
                                <div>Tipo de muestra:
                                    <?php echo e($examen->TipoMuestra); ?>

                                </div>
                            </th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = array_chunk($examen->pruebas->toArray(), 2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td width="50%"><?php echo e($col['Descripcion'] . ': ' . $col['Resultado']); ?></td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td colspan="2">Interpretación/Comentarios: <?php echo e($examen->Comentarios); ?></td>
                    </tr>
                    <?php if($examen->valido->IdEmpleado != null): ?>
                        <tr>
                            <td class="text-left border-top-bottom">
                                <div>
                                    <?php echo e('VALIDADO POR: ' . $examen->valido->FullName); ?>

                                </div>
                            </td>
                            <td class="text-left border-top-bottom">
                                <?php if($examen->HoraValidacion != null): ?>
                                    <div>
                                        <?php echo e('Fecha y hora de validación: ' . $examen->FechaValidacion . ' ' . date('h:i A', strtotime($examen->HoraValidacion))); ?>

                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php if($examen->verifico->IdEmpleado != null): ?>
                        <tr>
                            <td class="text-left border-top-bottom">
                                <div>
                                    <?php echo e('VERIFICADO POR: ' . $examen->verifico->FullName); ?>

                                </div>
                            </td>
                            <td class="text-left border-top-bottom">
                                <?php if($examen->FechaVerificacion != null): ?>
                                    <div>
                                        <?php echo e('Fecha y hora de verificación: ' . $examen->FechaVerificacion); ?>

                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php else: ?>
            <table width="100%" class="mt-10">
                <?php
                    $Allpics = $examen->pruebas->toArray();
                    $countRecords = count($Allpics);

                    //dividing array in to two array
                    $table1 = array_slice($Allpics, 0, $countRecords / 2 + 0.5);
                    $table2 = array_slice($Allpics, $countRecords / 2 + 0.5, $countRecords);
                ?>
                <tr>
                    <td colspan="2" class="sub-title text-left">
                        <?php echo e(str_replace($vowels, '', $examen->Descripcion)); ?>

                    </td>
                </tr>
                <tr class="border-top-bottom">
                    <td class="text-left border-top-bottom" style="font-weight: bold;">
                        <div>Fecha y hora de toma de prueba:
                            <?php if($examen->FechaTomaPrueba && $examen->child): ?>
                                <?php echo e($examen->FechaTomaPrueba); ?>

                            <?php endif; ?>
                            <?php if($examen->HoraTomaPrueba && $examen->child): ?>
                                <?php echo e(date('h:i A', strtotime($examen->HoraTomaPrueba))); ?>

                            <?php endif; ?>
                        </div>
                    </td>
                    <?php if($examen->TipoMuestra && $examen->child): ?>
                        <td class="text-left border-top-bottom" style="font-weight: bold;">
                            <div>Tipo de muestra:
                                <?php echo e($examen->TipoMuestra); ?>

                            </div>
                        </td>
                    <?php endif; ?>
                </tr>
                <tr>
                    <td width="50%">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <th class="sub-title text-left">
                                        ANTIBIOTICOS
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        S
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        I
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        R
                                    </th>
                                    <th width="15%" class="sub-title text-center">
                                        MIC
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $table1; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t1key => $prueba1): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="border-bottom">
                                            <?php echo e($prueba1['Descripcion']); ?>

                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            <?php echo e($prueba1['Resultado'] == 'SENSIBLE' ? 'X' : ''); ?>

                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            <?php echo e($prueba1['Resultado'] == 'INTERMEDIO' ? 'X' : ''); ?>

                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            <?php echo e($prueba1['Resultado'] == 'RESISTENTE' ? 'X' : ''); ?>

                                        </td>
                                        <td class="border-box">
                                            <?php echo e($prueba1['adicional']); ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </td>
                    <td width="50%">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <th class="sub-title text-left">
                                        ANTIBIOTICOS
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        S
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        I
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        R
                                    </th>
                                    <th width="15%" class="sub-title text-center">
                                        MIC
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $table2; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t2key => $prueba2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="border-bottom">
                                            <?php echo e($prueba2['Descripcion']); ?>

                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            <?php echo e($prueba2['Resultado'] == 'SENSIBLE' ? 'X' : ''); ?>

                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            <?php echo e($prueba2['Resultado'] == 'INTERMEDIO' ? 'X' : ''); ?>

                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            <?php echo e($prueba2['Resultado'] == 'RESISTENTE' ? 'X' : ''); ?>

                                        </td>
                                        <td class="border-box">
                                            <?php echo e($prueba2['adicional']); ?>

                                        </td>
                                    </tr>>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="title text-center">S: SENSIBLE I: INTERMEDIO R: RESISTENTE</td>
                </tr>
                <tr>
                    <td colspan="2">Interpretación/Comentarios: <?php echo e($examen->Comentarios); ?></td>
                </tr>
                <?php if($examen->empleadoValido != null): ?>
                    <tr>
                        <th class="text-left border-top-bottom">
                            <div>
                                <?php echo e('VALIDADO POR: ' . $examen->empleadoValido->ApellidoPaterno . ' ' . $examen->empleadoValido->ApellidoMaterno . ' ' . $examen->empleadoValido->Nombres); ?>

                            </div>
                        </th>
                        <th class="text-left border-top-bottom">
                            <?php if($examen->HoraValidacion != null): ?>
                                <div>
                                    <?php echo e('Fecha y hora de validación: ' . $examen->FechaValidacion . ' ' . date('h:i A', strtotime($examen->HoraValidacion))); ?>

                                </div>
                            <?php endif; ?>
                        </th>
                    </tr>
                <?php endif; ?>
                <?php if($examen->empleadoVerifico != null): ?>
                    <tr>
                        <th class="text-left border-top-bottom">
                            <div>
                                <?php echo e('VERIFICADO POR: ' . $examen->empleadoVerifico->ApellidoPaterno . ' ' . $examen->empleadoVerifico->ApellidoMaterno . ' ' . $examen->empleadoVerifico->Nombres); ?>

                            </div>
                        </th>
                        <th class="text-left border-top-bottom">
                            <?php if($examen->FechaVerificacion != null): ?>
                                <div>
                                    <?php echo e('Fecha y hora de verificación: ' . $examen->FechaVerificacion); ?>

                                </div>
                            <?php endif; ?>
                        </th>
                    </tr>
                <?php endif; ?>
            </table>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</body>

</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Laboratorio\Resources/views/reports/pdf/orden/custom_view/p_antibiograma.blade.php ENDPATH**/ ?>