<!DOCTYPE html>
<html lang="en">
    <?php
        $logoHospital = logoHospital('base64');
    ?>
<head>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ticket</title>
    <?php echo cssInLine('css/style_pdf_print.css'); ?>


</head>

<body>
    <table>
        <tr>
            <td width="20" rowspan="4">
            </td>
            <td rowspan="4">
                <?php if($logoHospital): ?>
                    <img src="<?php echo e($logoHospital); ?>" alt="Logo" style="width: 90px; height:90px;">
                <?php endif; ?>
            </td>
            <td colspan="2" class="pl-2 f-15">
                <?php echo e(strtoupper($data['servicio'])); ?>

            </td>
            <td rowspan="2" colspan="2">
                <img src=<?php echo e('data:image/png;base64,' . DNS1D::getBarcodePNG($data['nroDoc'], 'C128')); ?> alt="barcode"
                    width="100" height="40" style="vertical-align:bottom" />
            </td>
            <td class="pl-3">
                RIESGO DE CAIDAS:
            </td>
            <?php if($data['is_estancia']): ?>
                <td rowspan="4">
                    <div style="position:absolute; bottom: 0; rotate: -90; text-align: center; width: 25mm; right: 150px;">
                        <?php echo e($data['estancia_text']); ?>

                    </div>
                </td>
            <?php endif; ?>
        </tr>
        <tr>
            <td colspan="2" class="pl-2 f-14"><strong><?php echo e($data['paciente_text']); ?></strong> </td>
            <td class="pl-3">
                <input type="checkbox" name="alto" id="alto"> ALTO
            </td>
        </tr>
        <tr>
            <td class="pl-2 f-13">F.NAC:
                <?php echo e($data['fechaNacimiento']); ?>

            </td>
            <td class="f-13">
                EDAD: <?php echo e($data['edad_text']); ?>

            </td>
            <td class="f-14" colspan="2">
                
            </td>
            <td class="pl-3">
                <input type="checkbox" name="alto" id="alto"> MEDIO
            </td>
        </tr>
        <tr>
            <td class="pl-2 f-13">
                <?php echo e($data['doc_text']); ?>

            </td>
            <td class="f-13" colspan="3">
                F.INGRESO: <?php echo e($data['fechaHoraIngreso']); ?>

            </td>
            <td class="pl-3">
                <input type="checkbox" name="alto" id="alto"> BAJO
            </td>
        </tr>
    </table>
</body>

</html>
<style>
    .f-13 {
        font-size: 14px;
    }

    .f-14 {
        font-size: 14px;
    }

    .f-15 {
        font-size: 14px;
    }
</style>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Hospitalizacion\Resources/views/zebra/adulto.blade.php ENDPATH**/ ?>