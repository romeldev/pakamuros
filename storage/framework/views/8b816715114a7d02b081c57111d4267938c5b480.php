<html>

<body>
    <?php
        $solicitud = needle($solicitud);
        $establecimiento = establecimiento();
        $callbackFn = function ($item) {
            return '(' . ($item->Codigo ?? $item->CodigoCIE10) . ') ' . $item->Descripcion;
        };
        // dd($solicitud);
    ?>
    <table width="100%">
        <tr>
            <td></td>
        </tr>
        <tr>
            <td colspan="12" class="title text-center"> <strong> FORMATO DE CONSENTIMIENTO INFORMADO </strong></td>
        </tr>
    </table>
    <div>
        <p>Establecimiento de salud <strong class="cqx_csnmt_dotted"><?php echo e($establecimiento->nombre); ?></strong> Fecha
            <strong class="cqx_csnmt_dotted"><?php echo e(\Illuminate\Support\Carbon::now()->format('d-m-Y')); ?></strong>.
        </p>
        <p>Yo <strong class="cqx_csnmt_dotted"><?php echo e($solicitud->ApellidosNombres); ?></strong> identificado con Documento
            <strong class="cqx_csnmt_dotted">(<?php echo e($solicitud->TipoDocumento); ?>)</strong> N° <strong
                class="cqx_csnmt_dotted"><?php echo e($solicitud->NroDocumento); ?></strong> he
            sido informado por el <strong class="cqx_csnmt_dotted">Dr. <?php echo e($solicitud->Especialista); ?></strong>
            acerca de mi enfermedad, los
            estudios y tratamientos que ella requiere.
        </p>
        <p>Padezco de
            <span
                class="cqx_csnmt_dotted"><?php echo e($solicitud->Diagnosticos->map($callbackFn)->implode(', ')); ?>

            </span>
            y el tratamiento o procedimiento propuesto consiste en (descripción
            en términos sencillos)
            <span
                class="cqx_csnmt_dotted"><?php echo e($solicitud->Intervenciones->map($callbackFn)->implode(', ')); ?>

            </span>.
        </p>
        <p>Me ha informado de los riesgos, ventajas y beneficios del procedimiento;

            <?php if(count($raw->ComplicacionesMany) > 0): ?>
                <span
                    class="cqx_csnmt_dotted"><?php echo e($raw->ComplicacionesMany->map(function ($item) {return $item->descripcion;})->implode(', ')); ?>

                </span>
            <?php elseif(strlen($raw->Complicaciones) > 0): ?>
                <span class="cqx_csnmt_dotted"><?php echo e($raw->Complicaciones); ?>

                </span>
            <?php else: ?>
                <span><?php echo e(str_repeat('.', 418)); ?>

                </span>
            <?php endif; ?>
            , así como sobre la posibilidad de
            tratamientos alternativos
            <span class="cqx_csnmt_dotted">
                <?php echo e($solicitud->TratamientosAlt->map($callbackFn)->implode(', ')); ?>

            </span>
        </p>
        <p> y se ha referido a las consecuencias de no tratamiento;
            <?php if(count($raw->ConsecuenciasNotratamiento) > 0): ?>
                <span class="cqx_csnmt_dotted">
                    <?php echo e($raw->ConsecuenciasNotratamiento->map(function ($item) {return $item->descripcion;})->implode(', ')); ?>

                </span>
            <?php else: ?>
                <span class="cqx_csnmt_dotted"><?php echo e($raw->ConsecuenciasNoTrat); ?>

                </span>
            <?php endif; ?>
        </p>
        <p>He realizado las preguntas que consideré oportunas, todas las cuales han sido absueltas y con respuestas que
            considero suficiente y aceptables.</p>
        <p>Por lo tanto, <strong>en forma conciente y voluntaria doy mi consentimiento</strong> para que se me realice:
            <br>
            <span
                class="cqx_csnmt_dotted"><?php echo e($solicitud->Intervenciones->map(function ($item) {return '(' . $item->Codigo . ') ' . $item->Descripcion;})->implode(', ')); ?>.
            </span>
        </p>
        <p>teniendo pleno conocimiento de los posibles riesgos, complicaciones y beneficios que podrán desprenderse de
            dicho acto.</p>
    </div>
    <table width="100%">
        <tr>
            <td width="50%">
                <?php echo $__env->make('common::signature', ['mssg' => 'Firma del paciente o responsable legal'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php echo $__env->make('common::fingerprint', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
            <td width="50%" class="text-center">
                <?php echo $__env->make('common::signature', ['mssg' => 'Firma del profesional'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
        </tr>
        <tr>
            <td>
                <?php echo $__env->make('common::signature', ['mssg' => 'Firma de un testigo'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php echo $__env->make('common::fingerprint', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
            <td>
            </td>
        </tr>
        <tr>
            <td colspan="2"><strong>REVOCATORIA</strong></td>
        </tr>
        <tr>
            <td>
                <?php echo $__env->make('common::signature', ['mssg' => 'Firma del paciente o responsable legal'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php echo $__env->make('common::fingerprint', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
            <td width="50%">
            </td>
        </tr>

    </table>
</body>

</html>
<style>
    .cqx_csnmt_dotted {
        border-bottom: 2px dotted black;
    }
</style>
<?php /**PATH C:\laragon\www\pakamuros\Modules/CentroQuirurgico\Resources/views/pdf/salaOperacion/consentimiento.blade.php ENDPATH**/ ?>