@php
    use Modules\Common\Models\Parametro;
    use Illuminate\Support\Facades\Storage;
    $pathLogoApp = Parametro::findKey('IMAGEN.APP');       
    //$urlLogo = Storage::disk('public')->exists($pathLogoApp)? Storage::disk('public')->url($pathLogoApp): null;
    $urlLogo="/storage/".$pathLogoApp;
    
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    {{-- <meta name="viewport" content="user-scalable=no" /> --}}

    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @if ($urlLogo)
        <link rel="shortcut icon" href="{{$urlLogo}}" />
    @endif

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
