<html>

<body>
    <?php
        $solicitud = needle($solicitud);
    ?>
    <h3 class="text-center"><strong>SOLICITUD SALA DE OPERACIONES N° <?php echo e($solicitud->id); ?></strong></h3>
    <div style="width: 100%">
        <svg viewBox="0 0 1900 150" preserveAspectRatio="none">
            <style>
                .font-bold {
                    font-weight: bold;
                }
            </style>
            <rect id="check" x="1130" y="45" width="50" height="40" stroke="black" fill="white" />
            <use xlink:href="#check" transform="translate(250 0)" />
            <use xlink:href="#check" transform="translate(630 0)" />
            <text>
                <tspan y="30" font-size="30" font-weight="bold">FECHA CQX:</tspan>
                <tspan x="600" y="30" font-size="30" font-weight="bold">N°ARCHIVO:</tspan>
                <tspan x="1300" y="30" font-size="30" font-weight="bold">SIS:</tspan>
                <tspan x="0" y="80" font-size="30" font-weight="bold">SERV.PROCEDE:</tspan>
                <tspan x="900" y="80" font-size="30" font-weight="bold">EMERGENCIA:</tspan>
                <tspan x="1200" y="80" font-size="30" font-weight="bold">ELECTIVA:</tspan>
                <tspan x="1450" y="80" font-size="30" font-weight="bold">CIRUGIA DIA/PROC:</tspan>
                <tspan x="0" y="130" font-size="30" font-weight="bold">PACIENTE:</tspan>
                <tspan x="1300" y="130" font-size="30" font-weight="bold">EDAD:</tspan>
            </text>
            <text>
                <tspan x="250" y="30" font-size="30"><?php echo e($solicitud->FechaEstimadaQxFmt); ?></tspan>
                <tspan x="800" y="30" font-size="30"><?php echo e($solicitud->NroHistoriaClinica); ?></tspan>
                <tspan x="1400" y="30" font-size="30"><?php echo e($solicitud->SIS); ?>

                </tspan>
                <tspan x="250" y="80" font-size="30"><?php echo e($solicitud->Servicio); ?></tspan>
                <?php if($solicitud->EsEmergencia): ?>
                    <tspan x="1140" y="80" font-size="30" font-weight="bold">X</tspan>
                <?php endif; ?>
                <?php if($solicitud->EsEmergencia !== null && !$solicitud->EsEmergencia): ?>
                    <tspan x="1395" y="80" font-size="30" font-weight="bold">X</tspan>
                <?php endif; ?>
                <?php if($solicitud->EsEmergencia === null): ?>
                    <tspan x="1775" y="80" font-size="30" font-weight="bold">X</tspan>
                <?php endif; ?>
                <tspan x="250" y="130" font-size="30"><?php echo e($solicitud->ApellidosNombres); ?></tspan>
                <tspan x="1400" y="130" font-size="30"><?php echo e($solicitud->EdadText); ?></tspan>
            </text>
        </svg>
    </div>
    <table width="100%" class="mt-2">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="10%">CIE10</th>
                <th>DIAGNOSTICO</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $solicitud->Diagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="text-center"><?php echo e($loop->iteration); ?></td>
                    <td class="text-center"><?php echo e($detalle->CodigoCIE10); ?></td>
                    <td><?php echo e($detalle->Descripcion); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <table width="100%" class="mt-2">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="10%">Codigo</th>
                <th width="10%">CIE10</th>
                <th width="5%">Tipo</th>
                <th>INTERVENCIÓN QUIRÚRGICA</th>
            </tr>
        </thead>
        <tbody>
            <?php
                // dd($solicitud->intervenciones[0]);
            ?>
            <?php $__currentLoopData = $solicitud->Intervenciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="text-center"><?php echo e($loop->iteration); ?></td>
                    <td class="text-center"><?php echo e($detalle->Codigo); ?></td>
                    <td class="text-center"><?php echo e($detalle->CodigoCIE10); ?></td>
                    <td class="text-center"><?php echo e($detalle->tipo); ?></td>
                    <td><?php echo e($detalle->Descripcion); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php if(count($solicitud->Comorbilidades) > 0): ?>
        <table width="100%" class="mt-2">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="10%">CIE10</th>
                    <th><strong>COMORBILIDAD</strong></th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $solicitud->Comorbilidades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td class="text-center"><?php echo e($detalle->CodigoCIE10); ?></td>
                        <td><?php echo e($detalle->Descripcion); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

    <?php endif; ?>
    <table width="100%" class="mt-2">
        <tr>
            <td width="20%">
                <strong>CIRUJANO:</strong>
            </td>
            <td width="30%">
                <?php echo e($solicitud->Especialista); ?>

            </td>
            <td width="20%">
                <strong>ASISTENTE:</strong>
            </td>
            <td width="30%">
                <?php echo e($solicitud->AsistentesText); ?>

            </td>
        </tr>
        <tr>
            <td>
                <strong>HEMOGLOBINA:</strong>
            </td>
            <td>
                <?php echo e($solicitud->Hemoglobina->Resultado); ?>

                (<?php echo e(optional($solicitud->Hemoglobina)->FechaCreacion); ?>)
            </td>
            <td>
                <strong>GRUPO SANGUINEO:</strong>
            </td>
            <td>
                <?php echo e($solicitud->GrupoSanguineo->Resultado); ?>

                <?php echo e($solicitud->FactorRH->Resultado); ?>

                (<?php echo e(optional($solicitud->FactorRH)->FechaCreacion); ?>)
            </td>
        </tr>
        <tr>
            <td colspan="2" rowspan="2">
                <strong>Observaciones:</strong>
                <?php echo e($solicitud->Observacion); ?>

            </td>
            <td>
                <strong>TIEMPO OPER:</strong>
            </td>
            <td>
                <?php echo e($solicitud->TiempoOperatorio); ?>

            </td>
        </tr>
        <tr>
            <td colspan="2">
                <svg viewBox="0 0 240 80">
                    <line x1="0" y1="47" x2="230" y2="47" stroke="black"
                        stroke-width="1px" stroke-dasharray="5,5" />
                    <text x="10" y="60"><?php echo e($solicitud->Usuario); ?></text>
                    <text x="10" y="75">FIRMA Y SELLO</text>
                </svg>
            </td>
        </tr>
    </table>
</body>

</html>
<style>
    svg {
        top: 0;
        left: 0;
        bottom: 0;
        width: 62rem;
        height: 87rem;
    }
</style>
<?php /**PATH C:\laragon\www\pakamuros\Modules/CentroQuirurgico\Resources/views/pdf/salaOperacion/solicitud-deprecated.blade.php ENDPATH**/ ?>