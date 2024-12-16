<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        {{-- <meta http-equiv="X-UA-Compatible" content="IE=edge"> --}}
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>Module Emergencia</title>

       {{-- Laravel Mix - CSS File --}}
       {{-- <link rel="stylesheet" href="{{ asset('/bootstrap336/css/bootstrap.min.css') }}"> --}}
       {!! cssInline('bootstrap336/css/bootstrap.min.css') !!}

       <style>
            @page { margin: 10px; }
            body { margin: 10px; }
        </style>

    </head>
    <body>
        {{-- <div class="container" style="margin-top: 10px"> --}}
            @yield('content')
        {{-- </div> --}}

        {{-- Laravel Mix - JS File --}}
        {{-- <script src="{{ mix('js/emergencia.js') }}"></script> --}}
    </body>
</html>
