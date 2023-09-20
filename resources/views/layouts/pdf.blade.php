<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Template</title>

    {{-- <link rel="stylesheet" href="{{ asset('bootstrap336/css/bootstrap.min.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/style_pdf_print.css') }}"> --}}

    <style>
        body {
            font-size: 10px !important;
        }

        td {
            font-size: 10px !important;
        }
    </style>

</head>

<body>
    @yield('content')
</body>

</html>
