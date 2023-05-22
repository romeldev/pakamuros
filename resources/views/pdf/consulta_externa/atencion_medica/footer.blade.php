<html>

<body>
    <footer>
        <table width="100%">
            <tr>
                <td width="33%"><strong>Impreso el:</strong> {{ date('d-m-Y h:i A') }}</td>
                <td width="33%" style="text-align: center" rowspan="2"><strong>Página {PAGENO} de {nbpg}</strong></td>
                <td width="33%" style="text-align: center" class="border-top" rowspan="2"><strong>{{ $atencion->NombreMedico }}</strong></td>
            </tr>
            <tr>
                <td><strong>Generado por:</strong> {{ $usuarioGenera }}</td>
            </tr>
        </table>
    </footer>

</body>

</html>
