<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>OCUPACION DE CAMAS</title>
</head>
<body>

    @php
        $thStyle = implode(';', [
            "background-color: #2196F3",
            "color: white",
            "font-weight: bold",
        ]);
    @endphp
    <table width="100%" border="1">
        <thead>
            <tr style="background-color: red">
                <th colspan="2">OCUPACION DE CAMAS</th>
                <th colspan="3" align="right">{{ $fechaConsulta->format('d/m/Y H:m a') }}</th>
            </tr>
            <tr>
                <th>N°</th>
                <th>Servicio</th>
                <th>Camas</th>
                <th>Ocupadas</th>
                <th>Libres</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($servicios as $key => $servicio)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $servicio->Nombre }}</td>
                    <td align="right">{{ $servicio->Camas->count() }}</td>
                    <td align="right">{{ $servicio->Camas->where('IdEstadoCama', \App\SIGH\Models\Maestra\EstadoCama::OCUPADA)->count() }}</td>
                    <td align="right">{{ $servicio->Camas->where('IdEstadoCama', \App\SIGH\Models\Maestra\EstadoCama::DISPONIBLE)->count() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>