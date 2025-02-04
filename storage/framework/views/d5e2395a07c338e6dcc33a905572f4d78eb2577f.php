<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ticket</title>
    
    <?php echo cssInLine('/css/ticket.css'); ?>

</head>
<body>
    <div>
        <?php echo $__env->make('consultaexterna::reports.atencion.encabezado', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <hr class="line">

    <div class="text-center text-bold" style="font-size: 22px;">IMPRESIÓN DE PRUEBA</div>

    <hr class="line">

    <div>
        ESTA IMPRESIÓN ES DE PRUEBA, NO TIENE VALIDEZ LEGAL
    </div>
    <hr class="line">
    <div class="text-italic text-center">Fecha Impresión: <?php echo e(now()->format('d/m/Y h:i A')); ?></div>
    <div class="text-center text-italic"><?php echo e($user->FullName ?? ''); ?></div>

    <br> <br>
</body>
</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Soporte\Resources/views/tickets/test.blade.php ENDPATH**/ ?>