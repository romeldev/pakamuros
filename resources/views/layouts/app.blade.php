@php
    use Modules\Common\Models\Parametro;
    use Illuminate\Support\Facades\Storage;
    // $pathLogoApp = Parametro::findKey('IMAGEN.APP');
    // $urlLogo = Storage::disk('public')->exists($pathLogoApp) ? Storage::disk('public')->url($pathLogoApp) : null;
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>particles.js</title>
    <meta name="description" content="particles.js is a lightweight JavaScript library for creating particles.">
    <meta name="author" content="Vincent Garreau" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <link rel="stylesheet" media="screen" href="{{ asset('particles/css/style.css') }}">
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Nunito', sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .container {
            display: flex;
            width: 50%;
            height: 70vh;

            /* height: 70vh; */
            /* height: 100%; */
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.7);
            overflow: hidden;
            z-index: 2;
        
        }

        /* .login-section,
        .info-section {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        } */
        .login-section,
        .info-section {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            min-width: 200px; /* Evita que se haga demasiado pequeña */
            max-width: 50%; /* Limita el ancho máximo de cada sección */
        }

        .login-section {
            flex-direction: column;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-section img {
            /* width: 60px; */
            width: 180px;
            /* margin-right: 190px; */
            /* margin-left: 100px; */
            margin-top: -40px;
            align-items: center;
            /* height: 150px; */

            /* margin-bottom: -10px; */
        }
        
        /* .img-section img {

            width: 60px;
            margin-right:350px;
            margin-top: -100px;
        } */
        /* .logo-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo-container img {
        margin-right: 10px; 
    }
        */
        /* .small-logo {
            max-width: 140px;
            height: auto;
            margin-right: 100px;
            margin-top: -70px;

        } */

        /* .large-logo {
            max-width: 190px; 
            height: auto;
            width: 160px;
            margin-left: 80px;
            transform: translateY(-180px); 
            
        }
      */

        .login-section h2 {
            /* margin-bottom: 20px; */
            margin-left: 70px;
            /* position: relative; */
            margin-top: -50px;
            height: 50px;
            font-size: 30px;
            color: #333;
        }
        .login-section h3 {
            /* margin-bottom: 20px; */
            margin-left: 70px;
            /* position: relative; */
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
            max-width: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .login-section input {
            /* width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px; */
            width: 90%;
            border-width: initial;
            border-style: none;
            border-color: initial;
            border-image: initial;
            padding: 12px 15px;
            margin: 8px 0px;
            background-color: rgb(238, 238, 238);
            /* border: 1px solid #ccc; */
        }

        .login-section button {
            width: 70%;
            padding: 10px;
            background-color: #ff5722;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 10px;
            /* background-color: rgb(243, 243, 243);
            color: rgb(255, 255, 255);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            border-radius: 20px;
            border-width: 1px;
            border-style: solid;
            /* border-color: rgb(0, 95, 155); */
            /* background-color: #ff5722;
            border-image: initial;
            padding: 12px 45px;
            transition: transform 80ms ease-in; */ */
        }

        .info-section {
            /* background: linear-gradient(to right, #ff7e5f, #feb47b); */
            background: linear-gradient(to right, #1c7dbd, #e9e7e4);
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
        @media (max-width: 768px) {
            .container {
                width: 90%;
                flex-direction: column;
                height: auto;
            }

            .info-section {
                display: none;
            }

            .login-section {
                padding: 40px;
            }

            .login-section img {
                width: 120px;
                margin-bottom: 15px;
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
    </style>


</head>

<body>

    <div id="particles-js"></div>



    <div class="container">
        <div class="login-section">
            {{-- <div class="logo-container"> --}}
            {{-- <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-login-form/lotus.webp" alt="Logo"> --}}
            <img src="{{ asset('img/logo-pakamuros13.jpg') }}" alt="Logo" >
            {{-- <img src="{{ asset('img/logo-pakamuros6.jpg') }}"  alt="Logo" class="large-logo"> --}}
        {{-- </div> --}}

            {{-- <h2>PAKAMUROS</h2> --}}
            {{-- <h3>HOSPITAL SOFTWARE</h3> --}}
            <h4 style="color: rgb(116, 116, 116); margin: 10px 0px;">Iniciar Sesión</h4>
            <span style="color: rgb(116, 116, 116); font-size: 13px;">Ingrese su usuario y contraseña</span>
            <br>
            {{-- <br> --}}
            <form method="POST" action="">
                
                <input id="email" class="username" type="text" name="username" placeholder="Usuario" required>
                <input id="password" type="password" name="password" placeholder="Contraseña" required>
                <br>
                <button type="submit">INICIAR SESIÓN</button>
            </form>
            <div style="margin-top:20px">
                {{-- <a href="">Forgot password?</a> --}}
            {{-- <p>Av. Pakamuros 1289 <a href="">Jaén</a></p> --}}
            <p>Av. Pakamuros 1289 </p>

            </div>
            
        </div>
        <div class="info-section">
            {{-- <img src="{{ asset('img/logoHospi.png') }}" alt="Hospital" class="info-image"> --}}
            <div class="login-section">
            <img src="{{ asset('img/logoHospi.png') }}"  alt="Logo">
        </div>
        </div>
    </div>




    <script src="{{ asset('particles.js') }}"></script>
    <script src="{{ asset('particles/js/app.js') }}"></script>
    <script src="{{ asset('particles/js/lib/stats.js') }}"></script>


</body>

</html>
