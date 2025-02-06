<?php
    //$usuarioImprime = getUserAuth()->ApellidosNombres ?? 'Desconocido';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ticket</title>
    
    <?php echo cssInline('css/ticket.css'); ?>

</head>
<body>
    <?php echo $__env->make('layouts.ticket.encabezado', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <hr class="line">
    <div class="text-center text-bold" style="font-size: 22px;">
        <?php echo $__env->yieldContent('documento'); ?>
        <div style="padding-bottom:5px"><?php echo $__env->yieldContent('documentoSc'); ?></div>
        <div><?php echo $__env->yieldContent('puntoCarga'); ?></div>
        <div style="font-size:18px;"><?php echo $__env->yieldContent('adicional'); ?></div>
        <div style="font-size:26px; padding-bottom:5px"><?php echo $__env->yieldContent('cupo'); ?></div>
    </div>
    <div style="font-size: 17px"><!-- cuerpo -->
        <?php echo $__env->yieldContent('top'); ?>
        <div style="font-size: 19px">
            <strong>
            Fecha: <?php echo $__env->yieldContent('fecha'); ?>
            <span style="margin-left: 32px;">Hora: <?php echo $__env->yieldContent('hora'); ?></span>
            </strong>
        </div>
        <div><?php echo $__env->yieldContent('ordenPago'); ?></div>
        <div>Consultorio: <?php echo $__env->yieldContent('consultorio'); ?></div>
        <div>Prof. Salud: <?php echo $__env->yieldContent('medico'); ?></div>
        <hr class="line">
        <div class="text-bold" style="font-size: 19px">N° Archivo: <?php echo $__env->yieldContent('archivo'); ?></div>
        <div>Paciente: <?php echo $__env->yieldContent('paciente'); ?></div>
        <div>Edad: <?php echo $__env->yieldContent('edad'); ?></div>
        <div>N° Historia: <?php echo $__env->yieldContent('historia'); ?></div>
        
        <div>N° Cuenta: <?php echo $__env->yieldContent('cuenta'); ?></div>
        <div>Financiamiento: <?php echo $__env->yieldContent('financiamiento'); ?></div>
        <?php echo $__env->yieldContent('bottom'); ?>
    </div><!-- fin cuerpo -->
    <hr class="line">
    <div style="font-size: 14px">
        <div><?php echo $__env->yieldContent('creadoPor'); ?></div>
        <div style="margin-left: 79px"><?php echo $__env->yieldContent('fechaCrea'); ?></div>
        <div>Impreso Por: <?php echo e(ucwords(mb_convert_case($usuarioImprime,MB_CASE_LOWER, "UTF-8"))); ?></div>
        <div style="margin-left: 83px"><?php echo e(now()->format('d/m/Y h:i A')); ?></div>
    </div>
    <div class="text-center text-bold" style="margin: 20px 0;">
        <?php echo $__env->yieldContent('mensaje'); ?>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\pakamuros\resources\views/layouts/ticket/ticket.blade.php ENDPATH**/ ?>