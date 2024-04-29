<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HIS</title>
    <link href="{{ asset('his/style2.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css" rel="stylesheet">
</head>
<body>
    <table>
        <thead>
            <tr>
                <td class="nb" width="15px">&nbsp;</td><!--MARGEN-->
                <td class="nb" width="10px">&nbsp;</td>
                <td class="nb" width="20px">&nbsp;</td>
                <td class="nb" width="45px">&nbsp;</td>
                <td class="nb" width="80px">&nbsp;</td><!--HISTORIA CLINICA-->
                <td class="nb" width="10px">&nbsp;</td>
                <td class="nb" width="20px">&nbsp;</td>
                <td class="nb" width="100px">&nbsp;</td>
                <td class="nb" width="25px">&nbsp;</td>
                <td class="nb" width="25px">&nbsp;</td>
                <td class="nb" width="25px">&nbsp;</td>
                <td class="nb" width="15px">&nbsp;</td>
                <td class="nb" width="15px">&nbsp;</td>
                <td class="nb" width="30px">&nbsp;</td><!---->
                <td class="nb" width="30px">&nbsp;</td>
                <td class="nb" width="30px">&nbsp;</td><!---->
                <td class="nb" width="30px">&nbsp;</td><!-- ESTABLECIMIENTO-->
                <td class="nb" width="30px">&nbsp;</td><!-- SERVICIO-->
                <td class="nb" width="100px">&nbsp;</td>
                <td class="nb" width="20px">&nbsp;</td>
                <td class="nb" width="380px">&nbsp;</td><!--40 DX-->
                <td class="nb" width="20px">&nbsp;</td><!-- TIPO P DX-->
                <td class="nb" width="20px">&nbsp;</td><!-- TIPO D DX-->
                <td class="nb" width="20px">&nbsp;</td><!-- TIPO R DX-->
                <td class="nb" width="50px">&nbsp;</td><!--LAB 1-->
                <td class="nb" width="50px">&nbsp;</td><!--LAB 2-->
                <td class="nb" width="50px">&nbsp;</td><!--LAB 3-->
                <td class="nb" width="70px">&nbsp;</td>
                <td class="nb" width="50px">&nbsp;</td>
            </tr>
            @php
                dd($his);
            @endphp

            @include('consultaexterna::reports.hisConfig.his0')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>

            @include('consultaexterna::reports.hisConfig.his1')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>

            @include('consultaexterna::reports.hisConfig.his2')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>
        </thead>
        @include('consultaexterna::reports.hisConfig.his3')
    </table>
</body>
</html>
