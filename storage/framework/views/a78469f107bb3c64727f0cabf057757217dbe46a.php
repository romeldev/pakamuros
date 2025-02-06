
<?php
    $cita = $atencion->Cita;
    $cupo = str_pad($cita->Cupo, 2, '0', STR_PAD_LEFT);
    $cuenta = $atencion->Cuenta;

?>
<?php $__env->startSection('documento','TICKET DE CITA'); ?>
<?php if($cita->EsCitaAdicional===true): ?>
    <?php $__env->startSection('adicional','(Adicional)'); ?>
<?php endif; ?> 
<?php $__env->startSection('cupo', $cupo); ?>

<?php if($ordenPago): ?>
    <?php $__env->startSection('ordenPago','N° Ord.Pago: '.$ordenPago->idOrdenPago); ?>
<?php endif; ?>
<?php $__env->startSection('fecha',$cita->FechaInicio->format('d/m/Y')); ?>
<?php $__env->startSection('hora',$cita->FechaInicio->format('h:i A')); ?>
<?php $__env->startSection('consultorio',ucwords(strtolower($atencion->ServicioIngreso->Nombre))); ?>
<?php $__env->startSection('medico',ucwords(mb_convert_case($atencion->MedicoIngreso->Empleado->ApellidosNombres,MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('paciente',ucwords(mb_convert_case($atencion->Paciente->ApellidosNombres,MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('edad', $atencion->EdadText); ?>
<?php $__env->startSection('historia',$atencion->Paciente->NumeroHistoria); ?>
<?php $__env->startSection('cuenta',$atencion->IdCuenta); ?>
<?php $__env->startSection('archivo',$atencion->Paciente->NumeroArchivo); ?>
<?php $__env->startSection('financiamiento',$atencion->TipoFinanciamiento->Descripcion); ?>

<?php $__env->startSection('creadoPor','Creado Por: '.ucwords(mb_convert_case($cuenta->UsuarioCrea->Nombres.' '.$cuenta->UsuarioCrea->ApellidoPaterno,MB_CASE_LOWER, "UTF-8"))); ?>
<?php $__env->startSection('fechaCrea',$cuenta->FechaCreacion->format('d/m/Y h:i A')); ?>

<?php if($atencion->ServicioIngreso->Triaje===true): ?>
    <?php $__env->startSection('mensaje',$mensajeTriaje); ?>
<?php endif; ?>


<?php echo $__env->make('layouts.ticket.ticket', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\pakamuros\Modules/ConsultaExterna\Resources/views/reports/atencion/ticket.blade.php ENDPATH**/ ?>