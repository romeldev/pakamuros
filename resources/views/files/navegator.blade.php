<!doctype html>
<!--<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">-->
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="user-scalable=no" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- CSRF Token -->
    <link rel="shortcut icon" href="/img/hosp-svg.svg" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body>
    <h2>FICHEROS</h2>
    <ul>
        @foreach($ficheros as $fichero)
            @php
                $esArchivo = false;
                $archivoPartes = explode(".", $fichero);
                if(count($archivoPartes) == 2 && $archivoPartes[1] = "pdf")
                {
                    $esArchivo = true;
                }
            @endphp
            @if($esArchivo == true)
                <li><a href="{{asset('storage/Laboratorio')}}{{$partial_directory}}{{ $fichero }}">{{ $fichero }}</a></li>
            @else
                <li><a href="?partial_directory={{$partial_directory}}{{ $fichero }}">{{ $fichero }}</a></li>
            @endif
        @endforeach
    </ul>
</body>

</html>
