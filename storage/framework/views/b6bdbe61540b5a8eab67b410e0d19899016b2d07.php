<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Indicaciones</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }

        .firma {
            display: inline-block;
            padding: 5px;
            border-top: 2px solid #000;
            padding: 5px 10px;
        }
        
    </style>
</head>
<body>

    <?php
        // dd($receta->toArray());

        $establecimiento = App\SIGH\Models\Maestra\Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();
        $logoHospital = logoHospital('base64');
        $logoMinsa = imgInline('build/img/logo-minsa-black.png');

    ?>

    <div class="text-center">
        <img src="<?php echo e($logoMinsa); ?>" alt="Logo minsa" height="100">
    </div>
    
    <br>
    <div class="text-center text-bold">
        <div><?php echo e($establecimiento->Nombre); ?></div>
    </div>

    <br>
    <div class="text-center text-bold">
        <div>RECETA ÚNICA ESTANDARIZADA</div>
        <div>INDICACIONES</div>
        <div style="color: rgb(206, 71, 71); font-size: 22px">N° <?php echo e($receta->idReceta); ?></div>
    </div>


    <br>
    <div>
        Nombre y apellidos: <?php echo e($receta->Atencion->Paciente->ApellidosNombres); ?>

    </div>

    <br>
    <div>Medicamentos: </div>
    <ol style="margin: 0; padding-left: 20px;">
        <?php $__currentLoopData = $receta->Detalles->where('Item.TipoProducto', 0); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li style="margin-top: 4px;"><?php echo e($detalle->Indicacion2); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ol>

    <div class="text-center">
        <br><br><br><br><br>
        <div class="firma">
            <span><?php echo e($receta->Medico->Empleado->ApellidosNombres); ?></span>
            <?php if($receta->Medico->Colegiatura): ?>
                <br>
                <span>Colegiatura:  <?php echo e($receta->Medico->Colegiatura); ?></span>
            <?php endif; ?>
        </div>
    </div>

    <br>
    <div class="text-center">
        <table width="100%">
            <tr>
                <td>
                    <?php if($receta->FechaReceta): ?>
                        <?php echo e($receta->FechaReceta->format('d/m/Y')); ?>

                        <span style="display:inline-block; border-top: 2px solid #000">
                            Fecha de atención
                        </span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($receta->fechaVigencia): ?>
                        <?php echo e($receta->fechaVigencia->format('d/m/Y')); ?>

                        <span style="display:inline-block; border-top: 2px solid #000">
                            Válido hasta
                        </span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </div>
    
</body>
</html><?php /**PATH D:\developer\laravel\pakamuros\Modules/Reporte\Resources/views/receta-indicaciones/index.blade.php ENDPATH**/ ?>