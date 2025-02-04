<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>HEADER</title>

    <style>

        body {
            font-family: "Tahoma";
        }

        .numero {
            font-size: 14px;
            font-weight: bold;
            border: 1px solid black;
            width: 130px;
            padding: 8px;
            text-align: center;
            display: inline-block;
        }

        td {
            vertical-align: top;
        }

        .contrareferencia {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            padding: 8px;
            display: inline-block;
            border: 2px solid black;
        }
    </style>
</head>
<body>
    <?php
        
    ?>
    
    <table width="100%" border="0">
        <tr>
            <td width="200px">
                <img src="<?php echo e(imgInline('build/img/refcon-logo-minsa.png')); ?>" alt="logo" width="180px">
            </td>
            <td class="text-center" align="center">
                <div class="contrareferencia">
                    HOJA DE CONTRAREFERENCIA
                </div>
            </td>
            <td width="200px" style="text-align: right;">
                <div class="numero">
                    N° <?php echo e($contrareferencia->Numero?? 'S/N'); ?>

                </div>
            </td>
        </tr>
    </table>

    <div class="line"></div>

</body>
</html><?php /**PATH D:\developer\laravel\pakamuros\Modules/Reporte\Resources/views/hoja-contrareferencia/header.blade.php ENDPATH**/ ?>