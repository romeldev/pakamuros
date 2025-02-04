<?php
    $color = $dataset['color'];
    $maxColor = $dataset['maxColor'];

    $data = $dataset['data'];

    $minValue = $dataset['minValue'];
    $maxValue = $dataset['maxValue'];

    $minCell = $dataset['minCell'];
    $maxCell = $dataset['maxCell'];

    $maxColorValue = $dataset['maxColorValue'];

    $points = [];

    foreach ($data as $row) {
        $x = $row[0];
        $currentValue = $row[1];

        $c = interpolar($minValue, $minCell, $maxValue, $maxCell, $currentValue);

        $posX = $x0 + ($x * $wc);
        $posY = $y0 - ($c * $hc);

        $colorLine = floatval($currentValue ) > $maxColorValue ? $maxColor : $color;
        $points[] = [$posX, $posY, $colorLine];
        
    }

    $pointsText = array_map(function($point) {
        return implode(',', $point);
    }, $points);

    $pointsText = implode(' ', $pointsText);
?>

<?php $__currentLoopData = $points; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if($index < count($points)-1): ?>
        <?php
            $colorLine = $points[$index+1][2];
            $x1 = $points[$index][0];
            $y1 = $points[$index][1];
            $x2 = $points[$index+1][0];
            $y2 = $points[$index+1][1];
        ?>
        <line x1=<?php echo e($x1); ?> y1=<?php echo e($y1); ?> x2=<?php echo e($x2); ?> y2=<?php echo e($y2); ?> stroke=<?php echo e($colorLine); ?> stroke-width="1.5" fill="none" />
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php $__currentLoopData = $points; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $cx = $point[0];
        $cy = $point[1];
        $colorPoint = $point[2];
    ?>
    <circle cx="<?php echo e($cx); ?>" cy="<?php echo e($cy); ?>" r="2" fill=<?php echo e($colorPoint); ?> />
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



<?php
    $centerPoint = $dataset['center'];

    $firstPoint = $points[0]?? null;

    if($firstPoint) {
        $px1 = $firstPoint[0];
        $py1 = $firstPoint[1];

        $px = $centerPoint[0] + 8;
        $py = $centerPoint[1];
        $colorLine = $firstPoint[2];

        $radius = sqrt(pow($px1 - $px, 2) + pow($py1 - $py, 2)) * 2.5;
    }
?>

<?php if($firstPoint): ?>
    <path d="
        M <?php echo e($px1); ?>,<?php echo e($py1); ?>

        A <?php echo e($radius); ?>,<?php echo e($radius); ?> 0 0,1 <?php echo e($px); ?>,<?php echo e($py); ?>

    " fill="none" stroke=<?php echo e($colorLine); ?> stroke-width="1" />
<?php endif; ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Enfermeria\Resources/views/reports/grafica-sv/polyline-temp.blade.php ENDPATH**/ ?>