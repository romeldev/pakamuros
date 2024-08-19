<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <meta name="viewport" content="user-scalable=no" /> --}}

    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="shortcut icon" href="/logo/app-32.png" />


    <script src="{{ mix('/js/app.js') }}" defer></script>

    <link href="{{ mix('css/app.css')  }}" rel="stylesheet">



    <script>
        window.dd = (...args) => console.log(...args);
    </script>
</head>

<body>
    <div id="app">
        @yield('content')
    </div>
</body>

</html>
