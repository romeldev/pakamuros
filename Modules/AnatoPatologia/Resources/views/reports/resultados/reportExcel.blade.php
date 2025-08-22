<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta charset="UTF-8">
</head>
<body>
    <table border="1" style="border-collapse: collapse; width: 100%; font-size: 12px;">

            <tr>
                <td colspan="9" style="vertical-align: middle; font-size: 20px; border: 1px solid #000000; text-align: center;"><b>SOLICITUDES ANATOMÍA PATOLÓGICA</b></td>
            </tr>
            <tr>
                {{-- <th style="width: 10px">ID INFORME</th> --}}
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 12px; white-space: normal; word-wrap: break-word;">FECHA REPORTE</td>
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 10px; white-space: normal; word-wrap: break-word;">CÓDIGO AP</td>
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 35px; white-space: normal; word-wrap: break-word;">PACIENTE</td>
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 10px; white-space: normal; word-wrap: break-word;">EDAD</td>
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 12px; white-space: normal; word-wrap: break-word;">TIPO SOLICITUD</td>
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 30px; white-space: normal; word-wrap: break-word;">TIPO PIEZA</td>
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 10px; white-space: normal; word-wrap: break-word;">CANTIDAD</td>
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 10px; white-space: normal; word-wrap: break-word;">CIE 10</td>
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 50px; white-space: normal; word-wrap: break-word;">DIAGNÓSTICO</td>
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 35px; white-space: normal; word-wrap: break-word;">C. ORIGEN</td>
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 35px; white-space: normal; word-wrap: break-word;">P. DE LA SALUD</td>
                <td style="border: 1px solid #000000; text-align: center; height: 35px; width: 12px; white-space: normal; word-wrap: break-word;">POSITIVO CÁNCER</td>
            </tr>
            @foreach ($data as $item)
                <tr>
                    {{-- <td>{{ $item['IdInforme'] }}</td> --}}
                    <td style="border: 1px solid #000000; text-align: center; height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['FechaFinaliza'] }}</td>
                    <td style="border: 1px solid #000000; text-align: center; height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['Correlativo'] }}</td>
                    <td style="border: 1px solid #000000;                     height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['Paciente'] }}</td>
                    <td style="border: 1px solid #000000; text-align: center; height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['Edad'] }}</td>
                    <td style="border: 1px solid #000000; text-align: center; height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['Solicitud'] }}</td>
                    <td style="border: 1px solid #000000; text-align: center; height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['TipoPieza'] }}</td>
                    <td style="border: 1px solid #000000; text-align: center; height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['Cantidad'] }}</td>
                    <td style="border: 1px solid #000000; text-align: center; height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['CIE10'] }}</td>
                    <td style="border: 1px solid #000000;                     height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['Diagnostico'] }}</td>
                    <td style="border: 1px solid #000000;                     height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['ServicioOrigen'] }}</td>
                    <td style="border: 1px solid #000000;                     height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['UsuarioFinaliza'] }}</td>
                    <td style="border: 1px solid #000000;                     height: 30px; white-space: normal; word-wrap: break-word;">{{ $item['EsPositivo'] == 1 ? 'SI' : 'NO' }}</td>
                </tr>
            @endforeach
    </table>
</body>
</html>
