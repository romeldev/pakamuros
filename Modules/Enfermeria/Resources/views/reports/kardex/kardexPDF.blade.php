<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Module Enfermeria</title>
    <link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">

    {{-- Laravel Mix - CSS File --}}
    {{-- <link rel="stylesheet" href="{{ mix('css/enfermeria.css') }}"> --}}

</head>

<body>
    <table width="100%">
        <tbody>
            {{-- PACIENTE --}}
            <tr>
                <th class="border-box">APELLIDO PATERNO</th>
                <th class="border-box">APELLIDO MATERNO</th>
                <th class="border-box">NOMBRES</th>
                <th class="border-box">EDAD</th>
                <th class="border-box">PESO</th>
                <th class="border-box">GRUPO SANGUINEO Y FACTOR</th>
                <th class="border-box">FECHA INGRESO</th>
                <th class="border-box">HORA INGRESO</th>
            </tr>
            <tr>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Atencion->Paciente->ApellidoPaterno}}</td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Atencion->Paciente->ApellidoMaterno}}</td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Atencion->Paciente->Nombres}}</td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Atencion->Paciente->EdadText}}</td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Atencion->AtencionCe->TriajePeso}}</td>
                <td class="border-box" style="text-transform: uppercase;">
                    {{$kardex->Atencion->Paciente->GrupoSanguineoCalc}}
                    {{$kardex->Atencion->Paciente->FactorRhCalc}}
                </td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Atencion->FechaIngreso->format('d-m-Y')}}</td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Atencion->HoraIngreso}}</td>
            </tr>
            {{-- ATENCION --}}
            <tr>
                <th class="border-box">UPSS</th>
                <th class="border-box">SERVICIO</th>
                <th class="border-box">PISO</th>
                <th class="border-box">N°CAMA</th>
                <th class="border-box">N°HC</th>
                <th class="border-box">TIPO DE SEGURO</th>
                <th class="border-box">NRO DE SEGURO</th>
                <th class="border-box"></th>
            </tr>
            <tr>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Servicio->Especialidad->Nombre}}</td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Servicio->Nombre}}</td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Piso}}</td>
                <td class="border-box" style="text-transform: uppercase;"></td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Atencion->Paciente->NroDocumento}}</td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->FuenteFinanciamiento->Descripcion }}</td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->CodigoAsegurado }}</td>
                <td class="border-box" style="text-transform: uppercase;"></td>
            </tr>
            {{-- DIAGNOSTICOS --}}
            <tr>
                <th class="border-box" colspan="2">DIAGNOSTICO MÉDICO</th>
                <th class="border-box" colspan="2">DIAGNOSTICO ENFERMERIA</th>
                <th class="border-box text-center" colspan="5">GRADO DE DEPENDENCIA</th>
            </tr>
            <tr>
                <td class="border-box" style="text-transform: uppercase;">
                    {{ $kardex->Diagnosticos->map(function($medicamento){
                        return "($medicamento->CodigoCIE10) $medicamento->Descripcion";
                    })->implode(', ') }}
                </td>
                <td class="border-box" style="text-transform: uppercase;">
                    {{ collect($kardex->DiagnosticosEnf)->implode(', ') }}
                </td>
                <td class="border-box text-center" colspan="6" style="text-transform: uppercase;">{{$kardex->GradoDependencia->Descripcion }}</td>
            </tr>
            {{-- SEGUIMIENTO --}}
            @foreach ($kardex->Seguimientos as $key => $row)
                <tr>
                    @if ($key == 0)
                        <th class="border-box" colspan="2">FECHA INICIO Y SUSPENSION DE TEREAPEUTICA</th>
                    @endif
                    <td class="border-box">{{$row->FechaApertura->format('d-m-Y')}}</td>
                </tr>
                <tr>
                    @if ($key == 0)
                        <th class="border-box" colspan="2">DIETA</th>
                    @endif
                    <td class="border-box">{{$row->Dieta}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
