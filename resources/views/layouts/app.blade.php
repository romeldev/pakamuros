@php
    use Modules\Common\Models\Parametro;
    use Illuminate\Support\Facades\Storage;
    $pathLogoApp = Parametro::findKey('IMAGEN.APP');
    $urlLogo = Storage::disk('public')->exists($pathLogoApp)? Storage::disk('public')->url($pathLogoApp): null;
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @if ($urlLogo)
        <link rel="shortcut icon" href="{{$urlLogo}}" />
    @endif

    <!--
    <script src="{{ mix('/js/app.js') }}" defer></script>
    Scripts -->

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
    <style>
        .bk_container {
            position: relative;
        }

        .bk_center {
            position: absolute;
            top: 0%;
            width: 100%;
            text-align: center;
            font-size: 18px;
        }

        .bk-img {
            width: 100%;
            height: 100vh;
            /*margin-top: 5rem;*/
        }
        .bg-white-03 {
            background-color: rgba(255, 255, 255, 0.3);
        }
        .pez_img {
            position: absolute;
            text-align: center;
            top: 10%;
            right: 5%;
            opacity: 0.5;
        }
        .pez_img:hover {
            -webkit-transform: scaleX(-1);
            transform: scaleX(-1);
            opacity: 0.8;
        }

        @media only screen and (min-width: 600px) {
            .pez_img {
                right: 20%;
            }
        }
    </style>

    <script>

        function detectOrientation() {

            var backgroundImage = document.getElementById('background-image');

            if (typeof window.orientation !== 'undefined') {
                // Orientación disponible
                if (Math.abs(window.orientation) === 90) {
                    // Dispositivo en modo horizontal
                    // alert('Modo horizontal');
                    backgroundImage.src = "{{ asset('img/background.jpg') }}";
                } else {
                    // Dispositivo en modo vertical
                    // alert('Modo vertical');
                    backgroundImage.src = "{{ asset('img/background_verical.jpg') }}";
                }
            } else {
                // Orientación no disponible
                backgroundImage.src = "{{ asset('img/background.jpg') }}";
            }
        }

        // Ejecutar la función cuando se carga la página y cuando cambia la orientación del dispositivo
        window.addEventListener('DOMContentLoaded', detectOrientation);
        window.addEventListener('orientationchange', detectOrientation);
    </script>
</head>

<body>
    <div id="app" class="bk_container">
        <img id="background-image" class="bk-img" src="{{ asset('img/background.jpg') }}" alt="background" width="100vw" height="100vh">
        <div class="bk_center">
            <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
                <div class="container">
                    <a class="navbar-brand" href="{{ url('/') }}">
                        {{ config('app.name', 'Laravel') }}
                    </a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <!-- Left Side Of Navbar -->
                        <ul class="navbar-nav mr-auto">

                        </ul>

                        <!-- Right Side Of Navbar -->
                        <ul class="navbar-nav ml-auto">
                            <!-- Authentication Links -->
                            @guest
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}"><b>INICIAR SESIÓN</b>  </a>
                                </li>
                            @else
                                <li class="nav-item dropdown">
                                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        {{ Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno }} <span
                                            class="caret"></span>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                         document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>
                                    </div>
                                </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </nav>

            <main class="py-4" id="root_background">
                @yield('content')
            </main>

        </div>
        {{-- <img class="pez_img" src="{{ asset('img/carachama.png') }}" alt="carachama"> --}}
    </div>
</body>

</html>
