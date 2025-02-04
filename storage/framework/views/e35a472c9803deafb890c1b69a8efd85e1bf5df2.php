<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Receta - Footer</title>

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

        .text-start { text-align: left;}
        .text-end { text-align: right; }
        .text-center { text-align: center; }

        .firma {
            width: 100%;
            background: none;
            margin: 0 auto;
            text-align: center;
        }

        .firma-label {
            border-top: 2px solid #000;
        }
    </style>
</head>
<body>
    <div class="clearfix">
        <div style="width: 50%; float: left;">
            <div class="firma" style="width: 280px">
                <div class="firma-value">
                    &nbsp; <br>
                    &nbsp; <br>
                    &nbsp; <br>
                    &nbsp; <br>
                </div>
                <div class="firma-label">
                    <?php echo e($receta->Medico->Empleado->ApellidosNombres); ?> <br>
                    Colegiatura:  <?php echo e($receta->Medico->Colegiatura); ?>

                </div>
            </div>
        </div>
        <div style="width: 25%; float: left;">
            <div class="firma" style="width: 140px">
                <div class="firma-value">
                    &nbsp; <br>
                    &nbsp; <br>
                    &nbsp; <br>
                    <?php echo e($receta->FechaReceta? $receta->FechaReceta->format('d/m/Y') : '&nbsp;'); ?>

                </div>
                <div class="firma-label">
                    Fecha de atención
                </div>
            </div>
        </div>
        <div style="width: 25%; float: left;">
            <div class="firma" style="width: 140px">
                <div class="firma-value">
                    &nbsp; <br>
                    &nbsp; <br>
                    &nbsp; <br>
                    <?php echo $receta->fechaVigencia? $receta->fechaVigencia->format('d/m/Y') : '&nbsp;'; ?>

                </div>
                <div class="firma-label">
                    Válido hasta
                </div>
            </div>
        </div>
    </div>

    <div style="border-bottom: 1px solid black; margin: 4px 0;"></div>

    <div class="clearfix" style="font-size: 14px;">
        <div style="width: 70%; float: left;">
            <i>
                INT. SANT./SIS/SOAT/ FIRMA, DNI Y HUELLA DIGITAL
            </i>
        </div>
        <div style="width: 30%; float: left;" class="text-end">
            <i>
                PARA: FARMACIA - SISMED
            </i>
        </div>
    </div>
</body>
</html><?php /**PATH D:\developer\laravel\pakamuros\Modules/Common\Resources/views/reports/receta-unica/footer.blade.php ENDPATH**/ ?>