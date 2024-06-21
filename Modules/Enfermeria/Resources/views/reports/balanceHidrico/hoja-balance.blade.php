<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Balance</title>

    {{-- importar hce.css --}}
    <link rel="stylesheet" href="{{ asset('balanceH/style.css') }}">
    <!--link href="{{ asset('his/style.css') }}" rel="stylesheet"-->

    <style>
        /*.firma {
            min-width: 220px;
            display: inline-block;
            border-top: 1px solid black;
            margin-top: 100px;
            font-weight: bold;
        }*/
    </style>
</head>
<body>
    @php
       
       $turno = ['M','T','N']

    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>HOJA DE BALANCE HIDRICO DE ENFERMERIA</h2>
    </div>
    <br>

    <table>
        <thead>
            @include('enfermeria::reports.balanceHidrico.cabecera')
        </thead>
    </table>
    

</body>
</html>