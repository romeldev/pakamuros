<!DOCTYPE html>
<html lang="en">
    <?php
        $logoHospital = logoHospital('base64');
    ?>
<head>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ticket</title>
    <!-- Styles -->
    
    <?php echo cssInLine('css/style_pdf_print.css'); ?>

    <style>
        table tr td {
            font-size: 10px;
        }

        .content-size {
            /* width: 100mm; */
            height: 55mm;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .pl-30 {
            padding-left: 30mm;
        }

        .pl-10 {
            padding-left: 10mm;
        }

        .pl-130 {
            padding-left: 130mm;
        }

        .pt-5 {
            padding-top: 5mm !important;
        }
    </style>

</head>
<?php
    // dd($data);
?>

<body>
    <div class="pl-130 pt-5">
        <table>
            <tbody>
                <tr>
                    <td>
                        <div class="content-size">
                            <svg viewBox="0 0 200 50">
                                <text x="10" y="10" font-size="10"><?php echo e($data['paciente_text']); ?></text>
                                <text>
                                    <tspan x="10" y="20" font-size="10">HC: <?php echo e($data['nroDoc']); ?></tspan>
                                    
                                </text>
                                <text>
                                    <tspan x="10" y="30" font-size="10">F.NAC
                                        <?php echo e($data['fechaNacimiento']); ?>

                                    </tspan>
                                </text>
                                <text>
                                    <tspan x="10" y="40" font-size="10">F.ING
                                        <?php echo e($data['fechaHoraIngreso']); ?>

                                    </tspan>
                                    <tspan x="10" y="50" font-size="10"><?php echo e(trim(strtoupper($data['servicio']))); ?>

                                    </tspan>
                                </text>
                                <g>
                                    <rect x="155" y="20" width="10" height="10" stroke="black" fill="white" />
                                    <rect x="155" y="30" width="10" height="10" stroke="black" fill="white" />
                                    <rect x="155" y="40" width="10" height="10" stroke="black" fill="white" />
                                </g>
                                <text>
                                    <tspan x="155" y="19" font-size="10">RIESGO</tspan>
                                    <tspan x="167" y="30" font-size="10">ALTO</tspan>
                                    <tspan x="167" y="40" font-size="10">MEDIO</tspan>
                                    <tspan x="167" y="50" font-size="10">BAJO</tspan>
                                </text>
                            </svg>
                        </div>
                    </td>
                    <td>
                        <?php if($logoHospital): ?>
                            <img src="<?php echo e($logoHospital); ?>" alt="Logo" style="width: 45px; height: 45px;">
                        <?php endif; ?>
                    </td>
                    <td class="pl-10">
                        <img src=<?php echo e('data:image/png;base64,' . DNS1D::getBarcodePNG($data['nroDoc'], 'C128')); ?>

                            alt="barcode" width="60" height="20" />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Hospitalizacion\Resources/views/zebra/infante.blade.php ENDPATH**/ ?>