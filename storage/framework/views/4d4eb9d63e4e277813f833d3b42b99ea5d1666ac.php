<!-- Styles -->
<link href="<?php echo e(mix('css/style_pdf_print.css')); ?>" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">N° Historia Clínica</th>
            <th style="font-weight: bold;">N° Archivo</th>
            <th style="font-weight: bold;">Paciente</th>
            <th style="font-weight: bold;">Fecha Cita</th>
            <th style="font-weight: bold;">Profesional de la Salud</th>
            <th style="font-weight: bold;">Fecha Atención</th>
            <th style="font-weight: bold;">Servicio</th>
            <th style="font-weight: bold;">Consultorio</th>
     
          
        </tr>
    </thead>
    <tbody class="border-box">
        <?php $__currentLoopData = $citas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="border-box">
                
                
                <td class="border-box" style="font-size: 10px;"><?php echo e($hc->NroDocumento); ?></td>
                <td class="border-box" style="font-size: 10px;"><?php echo e($hc->NroHistoriaClinica); ?></td>
                <td class="border-box" style="font-size: 10px;"> <?php echo e($hc->Paciente); ?>

                <td class="border-box" style="font-size: 10px;"> <?php echo e($hc->Fecha_Cita); ?>

                <td class="border-box" style="font-size: 10px;"> <?php echo e($hc->NOMBRE_MEDICO); ?>

                <td class="border-box" style="font-size: 10px;"> <?php echo e($hc->Fecha_Cita); ?>

                <td class="border-box" style="font-size: 10px;"> <?php echo e($hc->ESPECIALIDAD); ?>

                 <td class="border-box" style="font-size: 10px;"> <?php echo e($hc->CONSULTORIO); ?>


            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php /**PATH C:\laragon\www\pakamuros\resources\views/excel/Citas/CitaReporte.blade.php ENDPATH**/ ?>