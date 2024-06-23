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
        .vertical-text {
            writing-mode: vertical-rl !important;
            text-orientation: mixed !important;
            word-break: break-word !important;
            width: 25px;
            white-space: normal;
            transform: rotate(180deg);
        }
        .bn{
            border: none; 
        }
    </style>
</head>
<body>
    

    {{-- TITULO --}}
    <!--div class="text-center">
        <h2>HOJA DE BALANCE HIDRICO DE ENFERMERIA</h2>
    </div-->
    <table style="font-size: .9rem">
        <thead>
            <tr>
                <td style="height: 10px; font-size: 1.6rem; padding-bottom: 10px;" class="bn" colspan="11">
                    <strong> HOJA DE BALANCE HÍDRICO DE ENFERMERÍA</strong>
                </td>
            </tr>
            @include('enfermeria::reports.balanceHidrico.cabecera')
        </thead>
    </table>

    <table style="font-size: .7rem">
        <thead>
            <tr>
                <td class="bn" width="15px"></td>
                <td class="bn" width="32px"></td>
                <td class="bn" width="90px"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn" width="40px"></td>
                <td class="bn" width="70px"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
            </tr>
        </thead>
        @include('enfermeria::reports.balanceHidrico.ingresosEgresos')
        <tr>
            <td style="height: 20px" colspan="13">BALANCE=</td>
        </tr>
        <tr>
            <td style="height: 50px" colspan="5">ENFERMERA QUE CIERRA <br>{{ $balanceHidrico->UsuarioApertura->ApellidosNombres}}</td>
            <td colspan="8"></td>
        </tr>
    </table>
    

</body>
</html>