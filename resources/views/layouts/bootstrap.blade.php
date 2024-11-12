<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>Template</title>

       {{-- Laravel Mix - CSS File --}}
       {{-- <link rel="stylesheet" href="{{ asset('bootstrap336/css/bootstrap.min.css') }}"> --}}
       {!! cssInLine('bootstrap336/css/bootstrap.min.css') !!}

       <style>
            @page { margin: 10px; }
            body { margin: 10px; }


            .text-bold {
                font-weight: bold;
            }
        </style>

    </head>
    <body>
        @yield('content')
    </body>
</html>
