<html>

<body>
<header>
    <table width="100%">
        <tr>
            <td width="20%" rowspan="3">
                <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 160px; height: 60px;">
            </td>
            <td width="60%" class="title text-center">
                <strong>{{ $cabecera->NombreEESS }}</strong>
            </td>
            <td width="20%" class="sub-title text-center border-box">
                <strong>N° ORDEN</strong>
            </td>
        </tr>
        <tr>
            <td width="80%" class="sub-title text-center">
                <strong>{{ $cabecera->DireccionEESS }}</strong>
            </td>
            <td class="border-box text-center" rowspan="2">
                <strong>{{ $cabecera->idReceta }}</strong>
            </td>
        </tr>
        <tr>
            <td width="80%" class="title text-center">
                {{ $cabecera->TelefonoEESS }}
            </td>
        </tr>
    </table>
</header>

<hr>

</body>

</html>
