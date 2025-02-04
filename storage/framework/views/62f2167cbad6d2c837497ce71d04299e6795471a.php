<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Receta</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            table-layout: fixed;
        }
    
        thead {
            display: table-header-group; /* Asegura que el encabezado se repita */
        }
    
        tfoot {
            display: table-footer-group; /* Asegura que el pie de tabla se mantenga */
        }
    
        tbody {
            display: table-row-group;
        }
    
        tr, td {
            page-break-inside: avoid; /* Evita que las filas se dividan */
        }

        .text-start { text-align: left;}
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        .line { border-bottom: 1px solid black; margin: 4px 0; }
    </style>
</head>
<body>

    <?php
        $atencionDiagnosticos = $receta->Atencion->AtencionDiagnosticos;
        $diagnosticos = $receta->Detalles->map(function($detalle) use ($atencionDiagnosticos) {
            $atencionDiagnostico = $atencionDiagnosticos->where('IdDiagnostico', $detalle->idDiagnostico)->first();
            return [
                'Codigo' => $detalle->Diagnostico->Codigo,
                'Nombre' => trim($detalle->Diagnostico->Descripcion),
                'Tipo' => $atencionDiagnostico? $atencionDiagnostico->SubClasificacionDx->Descripcion: '',
            ];
        })->unique()->values()->toArray();
    ?>

    
    <div class="clearfix">
        <div style="width: 75%; float: left;">
            Nombres y Apellidos: <?php echo e($receta->Atencion->Paciente->ApellidosNombres); ?>

        </div>
        <div style="width: 25%; float: left;" class="text-end">
            Edad: <?php echo e($receta->Atencion->EdadText); ?>

        </div>
    </div>

    
    <div class="clearfix">
        <div style="width: 75%; float: left;">
            Código de atención del SIS: <?php echo e($receta->Atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado); ?>

        </div>
        <div style="width: 25%; float: left;" class="text-end">
            HC: <?php echo e($receta->Atencion->Paciente->NumeroHistoria); ?>

        </div>
    </div>
    <br>


    <div class="clearfix">
        <div style="width: 30%; float: left;">
            <b>USUARIO</b>
            <br>
            <label><?php echo e($receta->Atencion->FuenteFinanciamiento->Descripcion); ?></label>
        </div>
        <div style="width: 35%; float: left;">
            <b>ATENCIÓN</b>
            <br>
            <label><?php echo e($receta->Atencion->TipoServicio->Descripcion); ?></label>
        </div>
        <div style="width: 35%; float: left;">
            <b>ESPECIALIDAD MÉDICA</b>
            <br>
            <label><?php echo e($receta->Servicio->Especialidad->Nombre); ?></label>
        </div>
    </div>
    <br>

    
    <div>
        <b>Diagnóstico (Definitivo/Presuntivo)</b>
        <ul style="margin: 0">

            <?php $__currentLoopData = $diagnosticos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li>
                <?php echo e($dx['Codigo']); ?> - <?php echo e($dx['Nombre']); ?> <i>(<?php echo e($dx['Tipo']); ?>)</i>
            </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <br>

    
    <div class="line"></div>
    <div>
        <b>Rp.</b>
    </div>

    <table width="100%" border="0">
        <thead>
            <tr class="text-bold" style="border-bottom: 1px solid black;">
                <td align="left" width="60px">CIE-10</td>
                <td align="center">Medicamento o Insumo <br> (Obligatorio DCI)</td>
                <td align="center" width="140px">Concentración</td>
                <td align="center" width="100px">Forma Farmaceutica</td>
                <td align="right" width="80px">Cantidad</td>
            </tr>
        </thead>

        <tbody>
            
                <?php $__currentLoopData = $receta->Detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($detalle->Diagnostico->Codigo); ?></td>
                        <td><?php echo e($detalle->Item->Codigo.' - '.$detalle->Item->Denominacion); ?></td>
                        <td><?php echo e($detalle->Item->Concentracion); ?></td>
                        <td><?php echo e($detalle->Item->FormaFarmaceutica); ?></td>
                        <td align="right"><?php echo e(fill($detalle->CantidadPedida, '0', 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
        </tbody>
    </table>
</body>
</html><?php /**PATH D:\developer\laravel\pakamuros\Modules/Common\Resources/views/reports/receta-unica/index.blade.php ENDPATH**/ ?>