<html>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">

<body>
    <?php
        $solicitud = needle($solicitud);
    ?>
    <h2 class="text-center"><strong>SOLICITUD SALA DE OPERACIONES </strong></h2>
    <div style="width: 100%">
        <table width="100%" class="mt-2">
            <tr>
                <td> <span class="text-bold">FECHA CQX:</span> <?php echo e($solicitud->FechaEstimadaQ); ?></td>
                <td><span class="text-bold">N° HISTORIA:</span> <?php echo e($solicitud->NroDocumento); ?></td>
                <td><span class="text-bold">FINANCIAMIENTO:</span> <?php echo e($solicitud->FuenteFinanciamiento); ?></td>
            </tr>
            <tr>
                <td><span class="text-bold">CONS. PROCEDE:</span> <?php echo e($solicitud->Servicio); ?></td>
                <td><span class="text-bold">TIPO CIRUGÍA:</span> <?php echo e($solicitud->TipoCirugia); ?></td>
                <!--td><span class="text-bold">SIS:</span> <?php echo e($solicitud->SIS); ?></td-->
                <td><span class="text-bold">EDAD:</span> <?php echo e($solicitud->EdadText); ?></td>   
            </tr>
            <tr>
                <td><span class="text-bold">PACIENTE:</span> <?php echo e($solicitud->ApellidosNombres); ?></td>
                <td><span class="text-bold">SEXO:</span> <?php echo e($solicitud->Sexo); ?></td>
                
            </tr>
        </table>    
    </div>
    <br>
    <table width="100%">
        <thead>
            <tr class="table-border">
                <th width="5%">#</th>
                <th width="10%">CIE10</th>
                <th>DIAGNÓSTICO</th>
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
    <br>
    <table width="100%">
        <thead>
            <tr class="table-border">
                <th width="5%">#</th>
                <th width="10%">CPMS</th>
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
    <br>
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

                (<?php echo e(isset($solicitud->Hemoglobina->FechaCreacion) ? \Carbon\Carbon::parse($solicitud->Hemoglobina->FechaCreacion)->format('d/m/Y H:i') : ''); ?>)
            </td>
            <td>
                <strong>GRUPO SANGUINEO:</strong>
            </td>
            <td>
                <?php echo e($solicitud->GrupoSanguineo->Resultado); ?>

                <?php echo e($solicitud->FactorRH->Resultado); ?>

                (<?php echo e(isset($solicitud->FactorRH->FechaCreacion) ? \Carbon\Carbon::parse($solicitud->FactorRH->FechaCreacion)->format('d/m/Y H:i') : ''); ?>)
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
                <?php echo e($solicitud->TiempoOperatorio); ?> Horas
            </td>
        </tr>
      
    </table>
</body>

</html>
</style>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Reporte\Resources/views/solicitud-qx/index.blade.php ENDPATH**/ ?>