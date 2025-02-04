<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    

    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Laravel')); ?></title>

    <link rel="shortcut icon" href="/logo/app-32.png" />


    <script src="<?php echo e(mix('/js/app.js')); ?>" defer></script>

    <link href="<?php echo e(mix('css/app.css')); ?>" rel="stylesheet">

    <script>
        window.dd = (...args) => console.log(...args);
    </script>
</head>

<body>
    <div id="app">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</body>

</html>
<?php /**PATH D:\developer\laravel\pakamuros-deploy\resources\views/layouts/spa.blade.php ENDPATH**/ ?>