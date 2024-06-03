<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HIS</title>
    <link href="{{ asset('his/style2.css') }}" rel="stylesheet">
</head>
<body>
    <table>
        <thead>
            <tr>
                <td class="nb" width="15px">&nbsp;</td><!--MARGEN-->
                <td class="nb" width="15px">&nbsp;</td>
                <td class="nb" width="35px">&nbsp;</td>
                <td class="nb" width="45px">&nbsp;</td>
                <td class="nb" width="80px">&nbsp;</td><!--HISTORIA CLINICA-->
                <td class="nb" width="25px">&nbsp;</td><!-- FINANCIAMIENTO -->
                <td class="nb" width="30px">&nbsp;</td><!-- FINANCIAMIENTO -->
                <td class="nb" width="150px">&nbsp;</td><!-- CENTRO POBLADO -->
                <td class="nb" width="25px">&nbsp;</td>
                <td class="nb" width="25px">&nbsp;</td>
                <td class="nb" width="25px">&nbsp;</td>
                <td class="nb" width="15px">&nbsp;</td>
                <td class="nb" width="40px">&nbsp;</td>
                <td class="nb" width="40px">&nbsp;</td><!---->
                <td class="nb" width="50px">&nbsp;</td><!-- peso -->
                <td class="nb" width="40px">&nbsp;</td><!---->
                <td class="nb" width="40px">&nbsp;</td><!-- ESTABLECIMIENTO-->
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
            </tr>
            @php
                //dd($his);
            @endphp

            @include('consultaexterna::reports.his.his0')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>

            @include('consultaexterna::reports.his.his1')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>

            @include('consultaexterna::reports.his.his2')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>
        </thead>
        @include('consultaexterna::reports.his.his3')
    </table>
</body>
</html>
