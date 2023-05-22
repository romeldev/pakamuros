<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type"
        content="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TRIAJE</title>

    @php
        $tdBlack = htmlStyle([
            'background-color' => '#7D72C0',
            'color' => '#ffffff',
            'text-align' => 'right !important',
        ]);

        // dd('class', $tdBlack);

    @endphp
</head>
<body>
    <table border="1">
        <thead>
            <tr class="table-header">
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">FECHA</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">HORA</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">APELLIDOS Y NOMBRES</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">DOC.ID</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">F.NACIMIENTO</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">TELEFONO</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">EDAD</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">SEXO</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">SIS</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">PART</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">ACOMPAÑANTE</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">DIAGNOSTICO</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">MEDICO</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">ASISTENTE</td>
                <td align="center" style="{{ implode(' ', [$tdBlack]) }}">MOTIVO CONSULTA</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($triajes as $triaje)
                @php
                    $diagnosticos = $triaje->triajeDiagnosticos->pluck('diagnostico.Descripcion')->implode(" , ");
                @endphp
                <tr>
                    <td align="center">{{ $triaje->created_at->format('d/m/Y') }}</td>
                    <td align="center">{{ $triaje->created_at->format('H:i') }}</td>
                    <td>{{ $triaje->ApellidosNombres }}</td>
                    <td>{{ $triaje->NroDocumento }}</td>
                    <td>{{ $triaje->FechaNacimiento? $triaje->FechaNacimiento->format('d/m/Y'): null }}</td>
                    <td>{{ $triaje->Telefono }}</td>
                    <td align="center">{{ $triaje->Edad }}</td>
                    <td align="center">{{ $triaje->IdTipoSexo==1? 'M': 'F' }}</td>
                    <td align="center">{{ $triaje->IdSiaSis!=null? 'X': null }}</td>
                    <td align="center">{{ $triaje->IdSiaSis==null? 'X': null }}</td>
                    {{-- <td>*</td> --}}
                    {{-- <td>*</td> --}}
                    <td>{{ $triaje->AcompanianteParentesco }}</td>
                    <td>{!! $diagnosticos !!}</td>
                    {{-- <td>*</td> --}}
                    <td>{{ $triaje->empleado->ApellidosNombres }}</td>
                    <td>{{ $triaje->asistente->ApellidosNombres }}</td>
                    <td>{{ $triaje->MotivoConsulta }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
