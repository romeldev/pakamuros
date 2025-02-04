<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo e(config('app.name', 'Laravel')); ?></title>

    <link rel="shortcut icon" href="/logo/app-32.png" />

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">

    <!-- Styles -->
    <style>
        html,
        body {
            background-color: #fff;
            color: #ffffff;
            font-family: 'Nunito', sans-serif;
            font-weight: 200;
            height: 100vh;
            margin: 0;
        }

        .full-height {
            height: 100vh;
        }

        .flex-center {
            align-items: center;
            display: flex;
            justify-content: center;
        }

        .position-ref {
            position: relative;
        }

        .top-right {
            position: absolute;
            right: 10px;
            top: 18px;
        }

        .content {
            text-align: center;
        }

        .title {
            font-size: 84px;
        }

        .links>a {
            color: #ffffff;
            padding: 0 25px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .1rem;
            text-decoration: none;
            text-transform: uppercase;
        }

        .m-b-md {
            margin-bottom: 30px;
        }


        .container {
            position: relative;
        }

        .center {
            position: absolute;
            top: 0%;
            width: 100%;
            text-align: center;
            font-size: 18px;
        }

        .bk_img {
            width: 100%;
            height: 100vh;
        }

        .pez_img {
            position: absolute;
            text-align: center;
            top: 10%;
            right: 0%;
            opacity: 0.5;
        }

        .pez_img:hover {
            -webkit-transform: scaleX(-1);
            transform: scaleX(-1);
            opacity: 0.8;
        }

        @media  only screen and (min-width: 600px) {
            .pez_img {
                right: 20%;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <img class="bk_img" src="<?php echo e(asset('img/background.jpg')); ?>" alt="background">
        <div class="flex-center position-ref full-height center">
            <?php if(Route::has('login')): ?>
                <div class="top-right links">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(url('/spa')); ?>"><b>Inicio</b></a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>"><b>INICIAR SESIÓN</b></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="content">
                <div class="title m-b-md">
                    <?php echo e(config('app.name', 'Laravel')); ?>

                </div>
            </div>
        </div>

    </div>
</body>

</html>
<?php /**PATH C:\laragon\www\pakamuros\resources\views/welcome.blade.php ENDPATH**/ ?>