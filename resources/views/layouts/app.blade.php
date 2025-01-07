@php
    use Modules\Common\Models\Parametro;
    use Illuminate\Support\Facades\Storage;
    // $pathLogoApp = Parametro::findKey('IMAGEN.APP');
    // $urlLogo = Storage::disk('public')->exists($pathLogoApp) ? Storage::disk('public')->url($pathLogoApp) : null;
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>PAKAMUROS</title>

    <meta name="description" content="particles.js is a lightweight JavaScript library for creating particles.">
    <meta name="author" content="Vincent Garreau" />
    <meta name="viewport"  content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">


    {{-- <link rel="icon" href="{{asset('img/logo-pakamuros3.jpg')}}" type="image/jpg"> --}}
    {{-- <link rel="icon" href="{{asset('img/favicon.ico')}}" type="image/x-icon"> --}}
    <link rel="icon" href="{{imgInLine('img/favicon.ico')}}" type="image/x-icon">


    <link rel="stylesheet" media="screen" href="{{ asset('particles/css/style.css') }}">


    <style>
        *, ::before, ::after {
            border: 0 solid #e5e7eb;
            box-sizing: border-box;
        }

        h4{
            font-size: 67px;
        }

        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Montserrat', Roboto;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
            padding: 1rem;
        }

        #particles-js {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .container {
            display: flex;
            max-width: 25rem;
            /* background-color: white;*/
            /* background-color: rgba(18, 74, 113, 0.8);  */
            background-color: rgba(18, 74, 113, 0.7);
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.7);
            overflow: hidden;
            z-index: 2;

        }

        .login-section,
        .info-section {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;

        }

        .login-section {
            /* padding: 25px 40px;   */
            padding: 30px 50px;
            flex-direction: column;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            /* gap: 1rem; */
            overflow: hidden; /* Evita el desbordamiento */



        }

        .login-section img {
            width: 30%;
            align-items: center;
        }

        .custom-logo {
            /* display: block; */
            display: inline-block; /* Hace que la imagen se comporte como texto en línea */
            vertical-align: middle; /* Alinea la imagen verticalmente con el texto */

            /* margin: 0;  */
            margin-right: 430px; /* Espacio entre el logo y el texto */

            font-family: 'Montserrat', Roboto;
            transform: scale(0.2); /* Escala la imagen al 50% de su tamaño original */
            transform-origin: center; /* Escala desde el centro */
            top: 0px; /* Mueve la imagen hacia arriba */
            height: auto;
            max-width: 100%; /* Limita el ancho máximo para no desbordar el contenedor */
            position: relative; /* Mantiene la posición relativa */

        }
                p {
            /* Ajusta el valor según sea necesario */

        }



        .login-section h2 {
             margin-left: 70px;
             margin-top: -50px;
            height: 50px;
            font-size: 30px;
            color: #333;
        }
        .login-section h3 {
             margin-left: 70px;
             margin-top: -19px;
            height: 50px;
            font-size: 10px;
            color: #333;
        }
        .login-section h4 {
            display: block;
            font-size: 1.17em;
            margin-block-start: 1em;
            margin-block-end: 1em;
            margin-inline-start: 0px;
            margin-inline-end: 0px;
            font-weight: bold;
            unicode-bidi: isolate;

        }


        .login-section form {
            width: 100%;
            flex-direction: column;
            align-items: center;
        }

        .login-section input {

            border-width: initial;
            border-style: none;
            border-color: initial;
            border-image: initial;
            padding: 12px 15px;
            margin: 8px 0px;
            background-color: rgb(238, 238, 238);
            width: 90%;
         }

        .login-section button {

            /* padding: 10px; */
            padding: 12px 45px;
            background-color: #4bafe9;
            /* border: none; */
            border: 1px #ff5722;

            color: white;
            font-weight: bold;
            font-size: 12px;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;

        }

        .info-section {
            /* background: linear-gradient(to right, #ff7e5f, #feb47b);  */
            /* background: linear-gradient(to right, #f0f2f5, #e5e7eb); */
            background: linear-gradient(to right, #ffffff, #ffffff);

            color: white;

            flex-direction: column;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }

        .info-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }
        .username {
            text-transform: uppercase;
        }

        /* Media Query para pantallas pequeñas */
        @media (min-width: 768px) {
            .container {
                max-width: 85%;
                min-height: 520px;
            }
        }
        @media (min-width: 1240px) {
            .container {
                max-width: 48rem;
                min-height: 520px;

            }
        }
        @media (min-width: 1240px) {
            .login-section {
                /* padding: 30px 50px; */
                padding: 1px 50px;
            }
        }
        @media (max-width: 767px) {
            .container {
                flex-direction: column;
                height: auto;
                min-height: 300px;

            }

            .info-section {
                display: none;
            }



            .login-section img {
                width: 120px;
            }



            .login-section h2 {
                font-size: 20px;
            }

            .login-section input {
                padding: 8px;
            }

            .login-section button {
                padding: 12px;
            }
        }
        #snowCanvas {
    position: fixed;
    top: 0;
    left: 0;
    z-index: 9999;
    pointer-events: none;  /* Asegura que no interfiera con la interacción de la página */
}

    /* Los copos de nieve se añadirán sobre el contenido sin afectar el layout */
    #particles-js {
        z-index: -1; /* Asegura que los copos de nieve no interfieran con el contenido */
    }

    </style>



</head>

<body>

    <div id="particles-js"></div>
    <!-- blade view -->
    <canvas id="snowCanvas" style="position: fixed; top: 0; left: 0; z-index: 9999; pointer-events: none;"></canvas>

    <div class="container">
        @yield('content')

    </div>

    @php
        $currentDate = now(); // Obtener la fecha actual
        $startDate = now()->startOfYear(); // 1 de enero
        $endDate = now()->setDate($currentDate->year, 11, 30)->endOfDay(); // 30 de noviembre (incluyendo las 23:59:59)
    @endphp

    <!-- Verificar si la fecha está dentro del rango entre 1 de enero y 30 de noviembre -->
    @if ($currentDate >= $startDate && $currentDate <= $endDate)
        <script src="{{ asset('particles.js') }}"></script>
    @endif

    {{-- <script src="{{ asset('particles.js') }}"></script> --}}
    <script src="{{ asset('particles/js/app.js') }}"></script>
    <script src="{{ asset('particles/js/lib/stats.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Obtener la fecha actual
            const currentDate = new Date();
            const startDate = new Date(currentDate.getFullYear(), 11, 1); // 1 de diciembre
            const endDate = new Date(currentDate.getFullYear() + 1, 0, 1); // 1 de enero del siguiente año

            // Condición para mostrar el canvas solo si está entre el 1 de diciembre y el 1 de enero
            if (currentDate >= startDate && currentDate <= endDate) {
                // Si está en el rango, mostrar el canvas
                const canvas = document.createElement('canvas');
                canvas.id = 'snowCanvas';
                canvas.style.position = 'fixed';
                canvas.style.top = '0';
                canvas.style.left = '0';
                canvas.style.zIndex = '9999';
                canvas.style.pointerEvents = 'none';

                // Añadir el canvas al DOM
                document.body.appendChild(canvas);

                const ctx = canvas.getContext("2d");

                // Ajustar tamaño inicial del canvas
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;

                const snowflakeCount = 120; // Cantidad de copos de nieve
                const snowflakeSpeed = 1.5; // Velocidad de caída de los copos

                // Crear copos de nieve con propiedades aleatorias
                const snowflakes = Array.from({ length: snowflakeCount }).map(() => ({
                    x: Math.random() * canvas.width,  // Posición aleatoria horizontal
                    y: Math.random() * canvas.height, // Posición aleatoria vertical
                    size: Math.random() * 35 + 10,    // Tamaño aleatorio entre 10px y 35px
                    speed: Math.random() * snowflakeSpeed + 0.8, // Velocidad aleatoria
                }));

                // Dibujar y animar los copos de nieve
                function draw() {
                    ctx.clearRect(0, 0, canvas.width, canvas.height); // Limpiar el canvas

                    snowflakes.forEach((flake) => {
                        ctx.font = `${flake.size}px Arial`;
                        ctx.fillStyle = "#d1fcfd"; // Color del copo de nieve ❆ "#aaf3f7"
                        ctx.textAlign = "center";
                        ctx.fillText("❆", flake.x, flake.y);

                        // Animar el copo (desplazamiento hacia abajo)
                        flake.y += flake.speed;

                        // Cuando el copo llega al fondo, se reinicia en la parte superior
                        if (flake.y > canvas.height) {
                            flake.y = -flake.size; // Coloca el copo en la parte superior
                            flake.x = Math.random() * canvas.width; // Reubica horizontalmente
                        }
                    });

                    requestAnimationFrame(draw); // Continuar el ciclo de animación
                }

                draw(); // Iniciar la animación de nieve
            } else {
                // Si no está en el rango, no hacer nada (canvas no se agrega)
                console.log('No es mes navideño');
            }
        });
    </script>

</body>

</html>
