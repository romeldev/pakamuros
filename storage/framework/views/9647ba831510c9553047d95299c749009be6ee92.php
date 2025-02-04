<!DOCTYPE html>
<html lang="en">
    <?php
        $logoHospital = logoHospital('base64');
    ?>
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

        .pl-70 {
            padding-left: 70mm;
        }

        .pl-67 {
            padding-left: 67mm;
        }

        .pt-2 {
            padding-top: 2mm !important;
        }

        .pt-4 {
            padding-top: 4mm !important;
        }
    </style>

</head>

<body>
    <?php echo $__env->yieldContent('content'); ?>
</body>

</html>
<?php /**PATH C:\laragon\www\pakamuros\Modules/Hospitalizacion\Resources/views/zebra/brazalete.blade.php ENDPATH**/ ?>