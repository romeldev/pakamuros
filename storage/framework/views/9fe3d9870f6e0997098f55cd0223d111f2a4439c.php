
<?php $__env->startSection('documentoSc','TIKET DE CITA EMERGENCIA'); ?>
<?php $__env->startSection('fecha',$atencion->FechaHoraIngreso->format('d/m/Y')); ?>
<?php $__env->startSection('hora',$atencion->FechaHoraIngreso->format('h:i A')); ?>
<?php $__env->startSection('consultorio', ucwords(mb_convert_case($atencion->ServicioIngreso->Nombre, MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('medico', ucwords(mb_convert_case($atencion->MedicoIngreso->Empleado->ApellidosNombres,MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('paciente',ucwords(mb_convert_case($atencion->Paciente->ApellidosNombres,MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('edad', $atencion->EdadText); ?>
<?php $__env->startSection('historia',$atencion->Paciente->NumeroHistoria); ?>
<?php $__env->startSection('cuenta',$atencion->IdCuenta); ?>
<?php $__env->startSection('archivo',$atencion->Paciente->NumeroArchivo); ?>
<?php $__env->startSection('financiamiento',$atencion->TipoFinanciamiento->Descripcion); ?>
<?php $__env->startSection('mensaje',parametro(346)); ?>
<?php echo $__env->make('layouts.ticket.ticket', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/tickets/bill.blade.php ENDPATH**/ ?>