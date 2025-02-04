<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Receta - Header</title>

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
        
        .numero-receta {
            display: block;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: rgb(228, 44, 44);
        }
    </style>
</head>
<body>
    <?php
        $establecimiento = App\SIGH\Models\Maestra\Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();
        $logoHospital = logoHospital('base64');
        $logoMinsa = imgInline('build/img/logo-minsa-black.png');
    ?>
    <div class="clearfix">
        <div style="width: 20%; float: left;">
            <img src="<?php echo e($logoMinsa); ?>" height="80px"/>
        </div>
        <div style="width: 60%; float: left; text-align: center;">
            <b style="font-size: 20px;"><?php echo e($establecimiento->Nombre); ?></b>
            <br>
            <b style="font-size: 20px;">RECETA ÚNICA ESTANDARIZADA</b>

            <span class="numero-receta">
                N° <?php echo e($receta->idReceta); ?>

            </span>
        </div>
        <div style="width: 20%; float: left; text-align: right">
            <img src="<?php echo e($logoHospital); ?>" height="80px"/>
        </div>
    </div>
</body>
</html><?php /**PATH D:\developer\laravel\pakamuros\Modules/Reporte\Resources/views/receta-medicamentos/header.blade.php ENDPATH**/ ?>