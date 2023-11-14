<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Empleados</title>
</head>
<body>

    <style>
        .cell {
            background:  #011E7C !important;
            color: white !important
        }
    </style>
    <table width="100%" border="1">
        <thead>
            <tr>
                <td align="center"><b>Apellidos</b></td>
                <td align="center"><b>Nombres</b></td>
                <td align="center"><b>Tipo.Doc</b></td>
                <td align="center"><b>Documento</b></td>
                <td align="center"><b>Condición Trabajo</b></td>
                <td align="center"><b>Tipo Empleado</b></td>
                <td align="center"><b>Colegiatura</b></td>
                <td align="center"><b>RNE</b></td>
                <td align="center"><b>Activo</b></td>
            </tr>
        </thead>
        <tbody>
            @foreach ($empleados as $empleado)
                <tr>
                    <td>{{ strtoupper($empleado->Apellidos) }}</td>
                    <td>{{ strtoupper($empleado->Nombres) }}</td>
                    <td align="center">{{ $empleado->TipoDocumento->Descripcion }}</td>
                    <td align="center">{{ $empleado->NroDocumento }}</td>
                    <td>{{ $empleado->CondicionEmpleado->Descripcion }}</td>
                    <td>{{ $empleado->TipoEmpleado->Descripcion }}</td>
                    <td align="center">{{ $empleado->Medico->Colegiatura }}</td>
                    <td align="center">{{ $empleado->Medico->rne }}</td>
                    <td align="center">{{ $empleado->esActivo? 'SI': 'NO' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
