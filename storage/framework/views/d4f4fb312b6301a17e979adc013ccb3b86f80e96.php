
<?php
    $atencion = $interconsulta->atencion;
    $paciente = $atencion->paciente;


    // $medico = $atencion->MedicoIngreso->Empleado->ApellidosNombres;
    $medico = $interconsulta->MedicoSolicitante->Empleado->ApellidosNombres;
    $consultorio = null;

    $fecha = $interconsulta->FechaSolicitud->format('d/m/Y');
    $hora = $interconsulta->FechaSolicitud->format('h:i A');

    if($interconsulta->IdEvolucion) {
        $evolucion = $interconsulta->Evolucion;
        $consultorio = $evolucion->Servicio->Nombre;
    }else {
        $consultorio = $atencion->ServicioIngreso->Nombre;
    }

?>
<?php $__env->startSection('documento','TICKET DE INTERCONSULTA'); ?>
<?php $__env->startSection('top'); ?>
<div>Servicio : Interconsulta</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('fecha',$fecha); ?>
<?php $__env->startSection('hora',$hora); ?>
<?php $__env->startSection('consultorio', ucwords(mb_convert_case($consultorio, MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('medico', ucwords(mb_convert_case($medico, MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('paciente',ucwords(mb_convert_case($atencion->Paciente->ApellidosNombres, MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('edad', $atencion->EdadText); ?>
<?php $__env->startSection('historia',$atencion->Paciente->NumeroHistoria); ?>
<?php $__env->startSection('cuenta',$atencion->IdCuenta); ?>
<?php $__env->startSection('archivo',$atencion->Paciente->NumeroArchivo); ?>
<?php $__env->startSection('financiamiento',$atencion->TipoFinanciamiento->Descripcion); ?>
<?php $__env->startSection('bottom'); ?>
<div>
    Especialidad : 
    <span><?php echo e(ucwords(mb_convert_case($interconsulta->EspecialidadSolicitada->Nombre, MB_CASE_LOWER, "UTF-8"))); ?></span>
</div>
<hr class="line">
<div>
    <b>Diagnóstico:</b> <br>
    <ul style="margin: 0; padding-left: 20px">
        <?php $__currentLoopData = $interconsulta->interconsultaDiagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($item->Diagnostico->CodigoNombre); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<div>
    <b>Resumen:</b> <br>
    <span><?php echo e($interconsulta->Resumen); ?></span>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('impresoPor','Impreso Por: '.ucwords(mb_convert_case($usuarioImprime,MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('mensaje','Conserve su TICKET-CENTRAL'); ?>
<?php echo $__env->make('layouts.ticket.ticket', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Common\Resources/views/reports/interconsulta/ticket.blade.php ENDPATH**/ ?>