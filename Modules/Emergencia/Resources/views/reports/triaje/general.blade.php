<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    {{-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> --}}
    {{-- <meta http-equiv="X-UA-Compatible" content="ie=edge"> --}}
    <title>Document</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <td>FECHA</td>
                <td>HORA</td>
                <td>APELLIDOS Y NOMBRES</td>
                <td>DOC.ID</td>
                <td>F.NACIMIENTO</td>
                <td>TELEFONO</td>
                <td>EDAD</td>
                <td>SEXO</td>
                <td>SIS</td>
                <td>PART</td>
                {{-- <td>HCL</td> --}}
                {{-- <td>DIRECCION</td> --}}
                <td>ACOMPAÑANTE</td>
                <td>DIAGNOSTICO</td>
                <td>DX.TIPO</td>
                {{-- <td>CONDICION.ALTA</td> --}}
                <td>MEDICO</td>
                <td>RESONSABLE</td>
                <td>MOTIVO CONSULTA</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($triajes as $triaje)
                @php
                    $dx = $triaje->triajeDiagnosticos->first();
                @endphp
                <tr>
                    <td align="center">{{ $triaje->created_at->format('d/m/Y') }}</td>
                    <td align="center">{{ $triaje->created_at->format('h:i A') }}</td>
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
                    <td>{{ $dx->diagnostico->Descripcion }}</td>
                    <td>{{ $dx->subclasificacionDx->Descripcion }}</td>
                    {{-- <td>*</td> --}}
                    <td>{{ $triaje->empleado->ApellidosNombres }}</td>
                    <td>{{ $triaje->responsable->ApellidosNombres }}</td>
                    <td>{{ $triaje->MotivoConsulta }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
