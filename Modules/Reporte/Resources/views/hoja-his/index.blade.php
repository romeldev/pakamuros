<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HIS</title>
    {{-- <link href="{{ asset('his/style-programas.css') }}" rel="stylesheet"> --}}
    {!! cssInLine('his/style-programas.css') !!}
</head>
<body>
    <table>
        <thead>
            <tr>
                <td class="nb" width="10px">&nbsp;</td><!--MARGEN-->
                <td class="nb" width="20px">&nbsp;</td>
                <td class="nb" width="30px">&nbsp;</td>
                <td class="nb" width="45px">&nbsp;</td>
                <td class="nb" width="120px">&nbsp;</td><!--HISTORIA CLINICA-->
                <td class="nb" width="40px">&nbsp;</td><!-- FINANCIAMIENTO -->
                <td class="nb" width="30px">&nbsp;</td><!-- FINANCIAMIENTO -->
                <td class="nb" width="220px">&nbsp;</td><!-- CENTRO POBLADO -->
                <td class="nb" width="40px">&nbsp;</td><!-- Edad -->
                <td class="nb" width="25px">&nbsp;</td><!-- Edad -->
                <td class="nb" width="40px">&nbsp;</td><!-- Sexo -->
                <td class="nb" width="40px">&nbsp;</td> <!-- 5 -->
                <td class="nb" width="40px">&nbsp;</td><!-- perimetro-->
                <td class="nb" width="60px">&nbsp;</td><!-- perimetro-->
                <td class="nb" width="60px">&nbsp;</td><!-- peso -->
                <td class="nb" width="50px">&nbsp;</td><!-- peso-->
                <td class="nb" width="40px">&nbsp;</td><!-- ESTABLECIMIENTO-->
                <td class="nb" width="30px">&nbsp;</td><!-- SERVICIO-->
                <td class="nb" width="100px">&nbsp;</td>
                <td class="nb" width="40px">&nbsp;</td><!-- 6 -->
                <td class="nb" width="380px">&nbsp;</td><!--40 DX-->
                <td class="nb" width="30px">&nbsp;</td><!-- TIPO P DX-->
                <td class="nb" width="30px">&nbsp;</td><!-- TIPO D DX-->
                <td class="nb" width="30px">&nbsp;</td><!-- TIPO R DX-->
                <td class="nb" width="50px">&nbsp;</td><!--LAB 1-->
                <td class="nb" width="50px">&nbsp;</td><!--LAB 2-->
                <td class="nb" width="50px">&nbsp;</td><!--LAB 3-->
                <td class="nb" width="95px">&nbsp;</td>
            </tr>
            @php
                //dd($his);
            @endphp

            @include('reporte::hoja-his.his0')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>

            @include('reporte::hoja-his.his1')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>

            @include('reporte::hoja-his.his2')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>
        </thead>
        @include('reporte::hoja-his.his3')
    </table>
</body>
</html>
