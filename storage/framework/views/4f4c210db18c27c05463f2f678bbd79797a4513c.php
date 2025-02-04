<?php
    $color = $dataset['color'];

    $data = $dataset['data'];
    $minValue = $dataset['minValue'];
    $maxValue = $dataset['maxValue'];

    $minCell = $dataset['minCell'];
    $maxCell = $dataset['maxCell'];

    $points = [];

    foreach ($data as $row) {
        $x = $row[0];
        $currentValue = $row[1];

        // interpolacion lineal
        // $c = $minCell + ((($maxCell - $minCell) / ($maxValue - $minValue)) * ($currentValue - $minValue));
        $c = interpolar($minValue, $minCell, $maxValue, $maxCell, $currentValue);
        // dd([
        //     'minValue' => $minValue,
        //     'minCell' => $minCell,
        //     'currentValue' => $currentValue,
        //     'currentCell' => $c,
        // ]);

        $posX = $x0 + ($x * $wc);
        $posY = $y0 - ($c * $hc);
        // dd($posX, $posY);
        $points[] = [$posX, $posY];
    }

    $pointsText = array_map(function($point) {
        return implode(',', $point);
    }, $points);

    $pointsText = implode(' ', $pointsText);

?>

<polyline points="<?php echo e($pointsText); ?>" stroke="<?php echo e($color); ?>" stroke-width="1.5" fill="none"  />

<?php $__currentLoopData = $points; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $cx = $point[0];
        $cy = $point[1];
    ?>
    <circle cx="<?php echo e($cx); ?>" cy="<?php echo e($cy); ?>" r="2" fill="<?php echo e($color); ?>" />
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



<?php
    $centerPoint = $dataset['center'];

    $firstPoint = $points[0]?? null;

    if($firstPoint) {
        $px1 = $firstPoint[0];
        $py1 = $firstPoint[1];

        $px = $centerPoint[0] + 8;
        $py = $centerPoint[1];

        // $d = "M $firstPointX $firstPointY Q $centerPointX $centerPointY $centerPointX $centerPointY";


        $radius = sqrt(pow($px1 - $px, 2) + pow($py1 - $py, 2)) * 2.5;
    }
?>

<?php if($firstPoint): ?>
    <path d="
        M <?php echo e($px1); ?>,<?php echo e($py1); ?>

        A <?php echo e($radius); ?>,<?php echo e($radius); ?> 0 0,1 <?php echo e($px); ?>,<?php echo e($py); ?>

    " fill="none" stroke="<?php echo e($color); ?>" stroke-width="1" />
<?php endif; ?><?php /**PATH C:\laragon\www\pakamuros\Modules/Enfermeria\Resources/views/reports/grafica-sv/polyline.blade.php ENDPATH**/ ?>