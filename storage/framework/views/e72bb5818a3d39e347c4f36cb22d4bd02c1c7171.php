<html>
<?php
    $headers = [];
    if (isset($resources['headers'])) {
        $headers = $resources['headers'];
    } else {
        $headers = array_keys((array) $resources['records'][0]);
    }
    $records = $resources['records'];
?>

<body>
    <table>
        <thead>
            <tr>
                <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $header): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $header = needle($header)->text ?? $header;
                    ?>
                    <th style="font-weight: bold;"><?php echo e($header); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $header): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $header = needle($header)->value ?? $header;
                        ?>
                        <td><?php echo e(needle($record)->{$header}); ?></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <th colspan="4" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR:
                    <?php echo e(Auth::user()->Nombres); ?> <?php echo e(Auth::user()->ApellidoPaterno); ?>

                    <?php echo e(Auth::user()->ApellidoMaterno); ?> - <?php echo e(\Carbon\Carbon::now()->format('Y-m-d H:i')); ?></th>
            </tr>
        </tbody>
    </table>

</body>
<?php /**PATH C:\laragon\www\pakamuros\resources\views/excel/common/common.blade.php ENDPATH**/ ?>