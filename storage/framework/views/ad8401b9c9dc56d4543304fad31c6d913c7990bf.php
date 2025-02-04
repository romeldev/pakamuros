<html>
<?php
    $headerPage = getDatosEncabezadoPdf();
    $logoHospital = logoHospital('base64');
?>
<body>
<header>
    <table width="100%">
        <tr class="">
            <td width="15%" rowspan="3" class="border-top">
                <?php if($logoHospital): ?>
                    <img src="<?php echo e($logoHospital); ?>" alt="Logo" style="width: 65px; height: 60px;">
                <?php endif; ?>
            </td>
            <td width="70%" class="text-center border-top">
                <strong class="title"><?php echo e($headerPage->nombre_establecimiento); ?></strong> <br>
                <span class="">RUC: <?php echo e($headerPage->ruc); ?></span> <br>
                <span class=""><?php echo e($headerPage->direccion); ?></span> <br>
            </td>
            <td width="15%" class="border-top mr-0">
                <span><?php echo e(date('d-m-Y')); ?></span> <br>
                <span><?php echo e(date('H:i A')); ?></span> <br>
                <span>{PAGENO} de {nbpg}</span>
            </td>
        </tr>
    </table>
</header>

</body>
<?php /**PATH C:\laragon\www\pakamuros\resources\views/pdf/common/footer_landscape.blade.php ENDPATH**/ ?>