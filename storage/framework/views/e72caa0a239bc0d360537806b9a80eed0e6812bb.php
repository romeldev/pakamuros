

<?php $__env->startSection('content'); ?>
    <div class="login-section">


        <div style="position: relative; top:35px;">
            <img src="<?php echo e(imgInLine('img/logo-pakamuros-s.png')); ?>"
                style="display: block; margin: 0 auto 7px;transform: translateY(-27px); font-family: 'Montserrat', Roboto" />
            <h4
                style="color: white; font-size: 15px; margin: 0; text-align: center; transform: translateY(-27px); font-family: 'Montserrat', sans-serif; ">
                PAKAMUROS SOFT</h4>
            <p
                style="color: rgb(124 221 252);font-size: 16px; font-family: 'Montserrat', Roboto; margin-top: 2px; transform: translateY(-27px) ">
                <b> V. <span id="version">Cargando...</span></b>

                <b style="color: #1cd31c; ">✔</b>
            </p>
        </div>
        <form action="<?php echo e(route('system.update.version')); ?>" method="GET">
            <?php echo csrf_field(); ?>

        </form>
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Realizar la solicitud GET a la ruta 'system.update.version'
                axios.get("<?php echo e(route('system.update.version')); ?>")
                    .then(function(response) {
                        console.log(response); // Para ver la respuesta completa en la consola
                        // Procesar el texto para obtener solo la parte principal de la versión
                        let versionCompleta = response.data.trim();
                        let versionPrincipal = versionCompleta.split('-')[0]; // Obtener solo "V. 8.2.0"

                        // Asignar la versión procesada al elemento HTML
                        document.getElementById('version').innerText = versionPrincipal;
                    })
                    .catch(function(error) {
                        // Si ocurre un error, muestra un mensaje de error
                        document.getElementById('version').innerText = "No disponible";
                        console.error("Error al obtener la versión:", error);
                    });
            });
        </script>


        <div style="margin-top:40px">
            <h4
                style="color: white;font-size: 20px; margin: 0 auto -8px;font-family: 'Montserrat', sans-serif;transform: translateY(-15px) ">
                Iniciar Sesión</h4>
            <p
                style="color: white;font-size: 14px; font-family: 'Montserrat', sans-serif; margin-top: 15px; transform: translateY(-15px)">
                Ingrese su usuario y contraseña</p>
        </div>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>

            <input id="email" placeholder="Usuario" type="text" class="username <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                name="email" value="" required autocomplete="email" autofocus onfocus="this.select()"
                style="padding-left: 15px; border-radius: 10px; font-family: 'Montserrat', sans-serif; transform: translateY(3px); text-transform: none; ">

            <input id="password" placeholder="Contraseña" type="password" class=" <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                name="password" required value="" autocomplete="current-password"
                style="padding-left: 15px; border-radius: 10px; font-family: 'Montserrat', sans-serif; transform: translateY(3px)">

            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="invalid-feedback" role="alert">
                    <strong><?php echo e($message); ?></strong>
                </span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
         
            <div class="form-group row" style="display: none;">
                <div class="col-md-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                        <label class="form-check-label" for="remember" style="color: white">
                            Recordar datos
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit"
                style=" font-family: 'Montserrat', sans-serif; transform: translateY(5px)">ACCEDER</button>

            <?php if(Route::has('password.request')): ?>
                <a class="btn btn-link" href="<?php echo e(route('password.request')); ?>" style="color: #1175da; ">
                    <?php echo e(__('Forgot Your Password?')); ?>

                </a>
            <?php endif; ?>

        </form>
        <div style="margin-top:20px">

            <p style="color: white;font-size: 13px; font-family: 'Montserrat', sans-serif; transform: translateY(5px);">
                Software de Gestión Hospitalaria

            </p>
            </p>
            <p style="color: white;font-size: 13px; font-family: 'Montserrat', sans-serif; transform: translateY(5px);  ">
                Desarrollado por: Hospital II - 2 General - Jaén
            </p>
            <p
                style="color: white; font-size: 11px; font-family: 'Montserrat', sans-serif;   transform: translateY(10px);   ">
                © Hospital General de Jaén. Todos los derechos reservados.
            </p>
        </div>

    </div>
    <?php
        $Parametro = \Modules\Common\Models\Parametro::where('Codigo', 'HOSPITAL')->first();
        // var_dump( $datosGenerales);
    ?>

    <?php
        $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
        $getValue = function ($codigo) use ($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };

        $nombre = $getValue('NOMBRE');
        $ruc = $getValue('RUC_EESS');
        $direccion = $getValue('DIRECCION');
        $telefono = $getValue('TELEFONO');

    ?>

    <div class="info-section">

        <img src="<?php echo e(asset('storage/' . $Parametro->ValorTexto)); ?>" alt="Logo" style="width:80%">
        <p
            style="color: rgb(5, 33, 114);font-size: 14px; font-family: 'Montserrat', Roboto; margin-top: 15px; transform: translateY(20px) ;
            text-decoration: underline; text-align: center;">
            <?php echo e($nombre); ?>

        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css" rel="stylesheet">

    <script>
        <?php if($errors->any()): ?>
            Swal.fire({
                title: "<h3 style='font-size: 20px; font-family: 'Montserrat', sans-serif;  '>Usuario y contraseña incorrecto</h3>",
                html: "<p style='font-size: 14px; font-family: 'Montserrat', sans-serif; color: #555555;'>Intente nuevamente por favor. <br> Si el error persiste contacte con el administrador.</p>", // Texto más pequeño y color gris suave
                iconHtml: `<i class="fas fa-times custom-icon"></i>`, // Usa Font Awesome para mostrar el ícono "X"
                padding: '1.5rem', // Reduce el padding interno
                customClass: {
                    popup: 'small-swal-popup', // Aplica estilos personalizados para reducir el alto
                    icon: 'no-icon', // Clase personalizada para ocultar el ícono predeterminado
                    confirmButton: 'custom-confirm-button' // Aplica una clase personalizada al botón de confirmación

                },
            });
        <?php endif; ?>
    </script>
<?php $__env->stopSection(); ?>

<style scoped>
    .small-swal-popup {
        font-size: 12px;
        /* Tamaño de las letras */
        height: auto;
        /* Ajuste automático del alto */
        max-height: 290px;
        /* Limita la altura máxima del modal */

    }

    .custom-icon {
        font-size: 60px;
        /* Tamaño del ícono */
        color: #ff6f6f;
        /* Color de la "X" */
        font-weight: bold;
        /* Peso de la fuente */
        display: flex;
        /* Flex para centrar el ícono */
        align-items: center;
        /* Alinea verticalmente */
        justify-content: center;
        /* Centra horizontalmente */
    }

    .custom-confirm-button {
        background-color: #ff0000;
        /* Color de fondo del botón */
        color: #fff;
        /* Color del texto del botón */
        border: none;
        /* Sin borde */
        border-radius: 5px;
        /* Bordes redondeados */
        padding: 8px 16px;
        /* Padding interno */
        font-size: 12px;
        /* Tamaño del texto */
    }

    /* Cambia el color del botón cuando se pasa el mouse por encima */
    .custom-confirm-button:hover {
        background-color: #ff0000;
        /* Color de fondo en estado hover */
    }

    .is-invalid {
        border-color: #e3342f;
        /* Color rojo para el borde del campo */
    }

    .invalid-feedback {
        color: #e3342f;
        font-size: 0.875rem;
    }

    /* Animación para el ícono */
    @keyframes  iconShake {
        0% {
            transform: rotate(0deg);
        }

        25% {
            transform: rotate(15deg);
        }

        50% {
            transform: rotate(-15deg);
        }

        75% {
            transform: rotate(10deg);
        }

        100% {
            transform: rotate(0deg);
        }
    }

    /* Animaciones para el modal y el ícono */
    .swal2-popup {
        animation: modalEnter 0.5s ease-out;
        /* Animación del modal */
    }

    .swal2-icon {
        animation: iconShake 0.5s ease-out;
        /* Animación del ícono */
    }
</style>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\developer\laravel\pakamuros-deploy\resources\views/auth/login.blade.php ENDPATH**/ ?>