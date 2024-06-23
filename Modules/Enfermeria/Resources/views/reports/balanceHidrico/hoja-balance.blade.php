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
        .bn{
            border: none; 
        }
        .bg-grey {
            background: rgb(188, 188, 188);
        }
    </style>
</head>
<body>
    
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
            <td style="height: 50px" colspan="5">{{ $balanceHidrico->UsuarioApertura->ApellidosNombres}}</td>
            <td colspan="8"></td>
        </tr>
    </table>
    

</body>
</html>