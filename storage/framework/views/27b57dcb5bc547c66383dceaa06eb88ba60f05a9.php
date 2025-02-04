<?php
    $color = $dataset['color'];

    $data = [];
    $data1 = [];

    foreach ($dataset['data'] as $row) {
        $parts = explode("/", $row[1]);
        $x = $row[0];
        $x = floor($x); // redondear al menor entero

        $y = $parts[0];
        $y1 = $parts[1];

        $ps = is_numeric($parts[0]) ? $parts[0] :  0;
        $pd = is_numeric($parts[1]) ? $parts[1] : 0;
        $height = ($ps - $pd)/10 * $hc; // 10=> intervalo eje y [alto de la barra]
        $data[] = [$x, $y, $height];
        $data1[] = [$x, $y1];
    }

    $minValue = $dataset['minValue'];
    $maxValue = $dataset['maxValue'];

    $minCell = $dataset['minCell'];
    $maxCell = $dataset['maxCell'];

    $points = [];
    foreach ($data as $row) {
        if(trim($row[1])==='') continue; // excluye cuando no se toma la presion

        $x = $row[0];
        $currentValue = $row[1];
        $c = interpolar($minValue, $minCell, $maxValue, $maxCell, $currentValue);
        $posX = $x0 + ($x * $wc);
        $posY = $y0 - ($c * $hc);
        $points[] = [$posX, $posY, $row[2]];
    }

    $pointsText = array_map(function($point) {
        return implode(',', $point);
    }, $points);

    $pointsText = implode(' ', $pointsText);

?>




<?php $__currentLoopData = $points; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    
    <?php

        $x = $point[0]+1;
        $y = $point[1];

        $w = 29;
        $h = $point[2];
    ?>

    <rect x="<?php echo e($x); ?>" y="<?php echo e($y); ?>" width="<?php echo e($w); ?>" height="<?php echo e($h); ?>" style="fill:rgb(135, 135, 135);stroke:rgb(70, 70, 70);stroke-width:1.5;opacity:0.8" />
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


<?php /**PATH C:\laragon\www\pakamuros\Modules/Enfermeria\Resources/views/reports/grafica-sv/barras.blade.php ENDPATH**/ ?>