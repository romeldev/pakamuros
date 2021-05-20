<html>

<body>
    <footer>
        <table width="100%">
            <tr>
                <td width="30%" class="text-center font-size-9" rowspan="2">
                    <strong>F. Impresión: <br>
                        {{ date('d-m-Y h:i A') }}</strong>
                </td>
                <td width="70%" style="text-align: center" class="border-top" rowspan="2">
                    <strong>{{ $atencion->NombreMedico }}</strong>
{{--                    <strong>FIRMA Y SELLO</strong>--}}
                </td>
            </tr>
        </table>
    </footer>

</body>

</html>
