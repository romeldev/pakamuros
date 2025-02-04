<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FUA</title>

    
    <?php echo cssInline('css/fua.css'); ?>

</head>
<body>

    <?php
        // dd($fua->toArray());

        
    ?>
    <table>
        <tr>
            <td>
                <?php echo $__env->make('sispro::fua.fua0', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
        </tr>
        <tr>
            <td>
                <?php echo $__env->make('sispro::fua.fua1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
        </tr>
        <tr>
            <td>
                <?php echo $__env->make('sispro::fua.fua2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
        </tr>
        <tr>
            <td>
                <?php echo $__env->make('sispro::fua.fua3', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
        </tr>
        <tr>
            <td>
                <?php echo $__env->make('sispro::fua.fua4', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
        </tr>
        <tr>
            <td>
                <table>
                    <tr>
                        <td width="60%" class="p0">
                            <?php echo $__env->make('sispro::fua.fua5', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                        <td width="40%" class="p0" style="padding-left: 5px !important">
                            <?php echo $__env->make('sispro::fua.fua6', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <?php echo $__env->make('sispro::fua.fua7', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
        </tr>
        <tr>
            <td>
                <?php echo $__env->make('sispro::fua.fua8', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
        </tr>
        <tr>
            <td>
                <?php echo $__env->make('sispro::fua.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div style="page-break-after:always;"></div>
            </td>
        </tr>

        <tr>
            <td>
                <?php echo $__env->make('sispro::fua.fua9', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </td>
        </tr>


        
        <?php if($esManual): ?>
            

            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.fua10_manual', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>
            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.fua11_manual', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>
            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.fua12_manual', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>

            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.fua13', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>
            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.fua14', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>
            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>
        <?php else: ?>
            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.fua10', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>
            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.fua11', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>
            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.fua12', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>
            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.fua13', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>
            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.fua14', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>
            <tr>
                <td>
                    <?php echo $__env->make('sispro::fua.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
<?php /**PATH D:\developer\laravel\pakamuros\Modules/SISPRO\Resources/views/fua/index.blade.php ENDPATH**/ ?>