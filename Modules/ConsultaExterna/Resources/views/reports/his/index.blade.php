<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HIS</title>
</head>
<body>
    <table width="100%" border="1">

        @foreach ($atenciones as $atencion)

            @php
                $paciente = $atencion->Paciente;

                $Dia = '5';
                $puerpera = '';
                $ApellidosNombres = $paciente->ApellidosNombres;
                $NroDocumento = $paciente->NroDocumento;
                $NroHistoria = $paciente->NroHistoria;
                $FechaNacimiento = $paciente->FechaNacimiento->format('d/m/Y');

                $DistritoProcedencia = $paciente->DistritoProcedencia->Nombre
                    .' ('.$paciente->DistritoProcedencia->Provincia->Nombre.')'
                    .' ('.$paciente->DistritoProcedencia->Provincia->Departamento->Nombre.')';

                $CentroPoblado = '';

                $Edad = $atencion->Edad;
                $TipoEdad = $atencion->TipoEdad->Codigo;
                $TipoSexo = $paciente->Sexo->IdTipoSexo;


            @endphp

            <tr>
                <td colspan="6">
                    PACIENTE: {{ $ApellidosNombres }}
                </td>
                <td colspan="7">
                    FECHA NACIMIENTO: {{ $FechaNacimiento }}
                </td>
                <td colspan="2">
                    FECHA RESULTADO DE Hb:
                </td>
            </tr>

            <tr>
                <td>#</td>
                <td rowspan="6">{{ $Dia }}</td>
                <td rowspan="2">{{ $NroDocumento }}</td>
                <td rowspan="3">03</td>
                <td rowspan="3">{{ $DistritoProcedencia }}</td>
                <td rowspan="6">{{ $Edad }}</td>
                <td rowspan="2">{{ $TipoEdad=='A'? 'A': '' }}</td>
                <td rowspan="3">{{ $TipoSexo==1? 'M': '' }}</td>
                <td rowspan="2">08</td>
                <td rowspan="2">09</td>
                <td rowspan="2">10</td>
                <td rowspan="2">11</td>
                <td rowspan="2">12</td>
                <td rowspan="2">13</td>
                <td rowspan="6">14</td>
            </tr>
            <tr>
                <td>#</td>
                {{-- <td>01</td> --}}
                {{-- <td>02</td> --}}
                {{-- <td>03</td> --}}
                {{-- <td>04</td> --}}
                {{-- <td>05</td> --}}
                {{-- <td>06</td> --}}
                {{-- <td>07</td> --}}
                {{-- <td>08</td>
                <td>09</td>
                <td>10</td>
                <td>11</td>
                <td>12</td>
                <td>13</td> --}}
                {{-- <td>14</td> --}}
            </tr>
            <tr>
                <td>#</td>
                {{-- <td>01</td> --}}
                <td rowspan="2">{{ $NroHistoria }}</td>
                {{-- <td>03</td> --}}
                {{-- <td>04</td> --}}
                {{-- <td>05</td> --}}
                <td rowspan="2">{{ $TipoEdad=='M'? 'M': '' }}</td>
                {{-- <td>07</td> --}}
                <td rowspan="2">08</td>
                <td rowspan="2">09</td>
                <td rowspan="2">10</td>
                <td rowspan="2">11</td>
                <td rowspan="2">12</td>
                <td rowspan="2">13</td>
                {{-- <td>14</td> --}}
            </tr>
            <tr>
                <td>#</td>
                {{-- <td>01</td> --}}
                {{-- <td>02</td> --}}
                <td rowspan="3">03</td>
                <td rowspan="3">{{ $CentroPoblado }}</td>
                {{-- <td>05</td> --}}
                {{-- <td>06</td> --}}
                <td rowspan="3">{{ $TipoSexo==2? 'F': '' }}</td>
                {{-- <td>08</td>
                <td>09</td>
                <td>10</td>
                <td>11</td>
                <td>12</td>
                <td>13</td> --}}
                {{-- <td>14</td> --}}
            </tr>
            <tr>
                <td>#</td>
                {{-- <td>01</td> --}}
                <td rowspan="2">{{ $puerpera }}</td>
                {{-- <td>03</td> --}}
                {{-- <td>04</td> --}}
                {{-- <td>05</td> --}}
                <td rowspan="2">{{ $TipoEdad=='D'? 'D': '' }}</td>
                {{-- <td>07</td> --}}
                <td rowspan="2">08</td>
                <td rowspan="2">09</td>
                <td rowspan="2">10</td>
                <td rowspan="2">11</td>
                <td rowspan="2">12</td>
                <td rowspan="2">13</td>
                {{-- <td>14</td> --}}
            </tr>
            <tr>
                <td>#</td>
                {{-- <td>01</td> --}}
                {{-- <td>02</td> --}}
                {{-- <td>03</td> --}}
                {{-- <td>04</td> --}}
                {{-- <td>05</td> --}}
                {{-- <td>06</td> --}}
                {{-- <td>07</td> --}}
                {{-- <td>08</td>
                <td>09</td>
                <td>10</td>
                <td>11</td>
                <td>12</td>
                <td>13</td> --}}
                {{-- <td>14</td> --}}
            </tr>
        @endforeach
    </table>
</body>
</html>
