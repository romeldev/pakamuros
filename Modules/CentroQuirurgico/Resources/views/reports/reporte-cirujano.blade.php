<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>REPORTE CIRUJANO</title>

    {{-- @php cssInline('balanceH/style.css'); @endphp --}}
    {!! cssInline('/css/anestesiologo.css') !!}
    {{-- <link rel="stylesheet" href="{{ asset('balanceH/style.css') }}"> --}}
</head>
<body>
    
  
    <table style="font-size: .9rem">
        <thead>
            <tr>
                <td style="height: 10px; font-size: 1.6rem; padding-bottom: 10px;" class="bn" colspan="12">
                    <strong> REPORTE CIRUJANO     </strong>
                </td>
            </tr>
            @include('centroquirurgico::reports.cabeceraCirujano')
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
        @include('centroquirurgico::reports.cirujano-contenido')

        {{-- @include('enfermeria::reports.balanceHidrico.ingresosEgresos') --}}
        
        {{-- <tr>
            <td style="height: 50px" colspan="5">{{ $bHidrico->UsuarioCierre->ApellidosNombres ?? ''}}</td>
            <td colspan="8"></td>
        </tr> --}}
    </table>
    

</body>
</html>