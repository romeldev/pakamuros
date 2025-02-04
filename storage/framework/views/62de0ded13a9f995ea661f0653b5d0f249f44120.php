<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Informe Alta</title>

    
    <link rel="stylesheet" href="<?php echo e(asset('css/oficio.css')); ?>">
    

    <style>
        body {
            font-size: 16px;
            font-family: Tahoma;
        }
    </style>
</head>
<body>
    <?php
        $paciente = $atencion->paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;

        $diagnosticosIngreso = $atencion->AtencionDiagnosticosIngreso;
        $diagnosticosEgreso = $atencion->AtencionDiagnosticosEgreso;

    ?>

    
    <div class="text-center">
        <h3>INFORME DE ALTA</h3>
    </div>

    
    <p>
        <b>1.- </b>
        <span>
            <b>Nombres y apellidos del paciente: </b><?php echo e($paciente->ApellidosNombres); ?>

        </span>
    </p>
    
    <div class="paragraph">
        <b>2.- </b>
        <span style="margin-right: 20px">
            <b>N° HC: </b><?php echo e($paciente->NumeroHistoria); ?>

        </span>
        <span style="margin-right: 20px">
            <b>Edad: </b><?php echo e($paciente->FechaNacimiento? $paciente->FechaNacimiento->age . ' años': ''); ?>

        </span>
        <span style="margin-right: 20px">
            <b>Sexo: </b><?php echo e($paciente->Sexo->Descripcion); ?>

        </span>
        <span>
            <b>Servicio: </b><?php echo e($atencion->ServicioEgreso->Nombre); ?>

        </span>
    </div>

    
    <div class="paragraph">
        <b>3.- </b>
        <span style="margin-right: 20px">
            <b>Fecha de ingreso: </b><?php echo e($atencion->FechaHoraIngreso->format('d/m/Y H:i')); ?>

        </span>
        <span style="margin-right: 20px">
            <b>Fecha de alta: </b><?php echo e($atencion->FechaHoraEgreso? $atencion->FechaHoraEgreso->format('d/m/Y H:i'): null); ?>

        </span>
    </div>

    <!-- DIAGNÓSTICOS DE INGRESO -->
    <div class="paragraph">
        <b>4.- Diagnósticos de ingreso:</b>
        <ul class="list" style="margin-top: 6px">
            <?php $__currentLoopData = $diagnosticosIngreso; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e("{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})"); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>

    <!-- PROCEDIMIENTOS EFECTUADOS -->
    <div class="paragraph">
        <b>5.- Procedimientos efectuados:</b>
        <div class="text-justify">
            <?php echo nl2br(e($atencion->AtencionAlta->Procedimientos)); ?>

        </div>
    </div>

    <!-- TRATAMIENTOS -->
    <div class="paragraph">
        <b>6.- Tratamientos:</b>
        <div class="text-justify">
            <?php echo nl2br(e($atencion->AtencionAlta->Tratamientos)); ?>

        </div>
    </div>

    <!-- DIAGNÓSTICOS DE INGRESO -->
    <div class="paragraph">
        <b>7.- Diagnósticos de alta:</b>
        <ul class="list" style="margin-top: 6px">
            <?php $__currentLoopData = $diagnosticosEgreso; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e("{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})"); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>

    <!-- PRONÓSTICO -->
    <div class="paragraph">
        <b>8.- Pronóstico:</b>
        <div class="text-justify"><?php echo e($atencion->AtencionAlta->Pronostico); ?></div>
    </div>

    <!-- RECOMENDACIONES -->
    <div class="paragraph">
        <b>9.- Recomendaciones para el manejo de la enfermedad, problema o condición del paciente que ameritó la hospitalización</b>
        <div class="text-justify">
            <?php echo nl2br(e($atencion->AtencionAlta->Recomendaciones)); ?>

        </div>
    </div>
    <!-- RECOMENDACIONES -->
    <div class="paragraph">
        <b>10.- Responsable de la atencion</b>
        <span style="margin-right: 20px">
            <?php echo e($atencion->MedicoEgreso->Empleado->ApellidosNombres); ?>

        </span>
        <span style="margin-right: 20px">
            <b>Colegiatura: </b>
            <?php echo e($atencion->MedicoEgreso->Colegiatura); ?>

        </span>
    </div>

</body>
</html>

<?php /**PATH C:\laragon\www\pakamuros\Modules/Emergencia\Resources/views/reports/informe-alta.blade.php ENDPATH**/ ?>