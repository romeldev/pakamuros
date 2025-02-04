<table width="100%">
    <tr>
        <td colspan="3" class="border-top pt-2">
            <strong>3. PROTOCOLO DE SELECCIÓN DEL DONANTE: </strong> PARA SER COMPLETADO CON APOYO DEL
            EXAMINADOR
        </td>
    </tr>
    <?php $__currentLoopData = $respuestas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $resp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $sexo_filter = $resp['tipo_sexo_id'] ? $resp['tipo_sexo_id'] == $post_paciente->IdTipoSexo : true;
        ?>
        <?php if($sexo_filter): ?>
            <tr>
                <td class="border-bottom-groove">
                    <?php echo e($resp['pregunta']); ?>

                    <?php if($resp['tiene_repregunta'] && $resp['respuesta']): ?>
                        <strong><?php echo e($resp['repregunta']); ?></strong>
                    <?php endif; ?>
                </td>
                <?php if($resp['type'] == 'boolean'): ?>
                    <td class="border-bottom-groove">
                        <?php if($resp['respuesta']): ?>
                            SI
                        <?php endif; ?>
                    </td>
                    <td class="border-bottom-groove">
                        <?php if(!$resp['respuesta']): ?>
                            NO
                        <?php endif; ?>
                    </td>
                <?php else: ?>
                    <?php if($resp['type'] == 'date'): ?>
                        <td class="border-bottom-groove" colspan="2">
                            <?php echo e(dateFormat($resp['respuesta'], 'd/m/Y')); ?>

                        </td>
                    <?php else: ?>
                        <td class="border-bottom-groove" colspan="2">
                            <?php echo e($resp['respuesta']); ?>

                        </td>
                    <?php endif; ?>
                <?php endif; ?>
            </tr>
            <?php if($resp['tiene_repregunta'] && $resp['respuesta']): ?>
                <tr>
                    <td>
                        <strong>
                            <?php echo e(implode(
                                ', ',
                                collect($resp['respuestasRePregunta'])->map(function ($item) {
                                        return $item['respuesta'];
                                    })->toArray(),
                            )); ?>

                        </strong>
                    </td>
                </tr>
            <?php endif; ?>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>
<?php /**PATH C:\laragon\www\pakamuros\Modules/BancoSangre\Resources/views/pdf/donacion/layouts/cuetionario.blade.php ENDPATH**/ ?>