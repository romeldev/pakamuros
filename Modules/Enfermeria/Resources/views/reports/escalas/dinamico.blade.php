<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        @foreach ($escala->escalaDetalles as $subescala)
            {{ $subescala->subescala->Descripcion ?? 'Sin nombre' }}
        @endforeach
    </title>
    {{-- importar hce.css --}}
    {{-- {{ !! cssInLine('css/oficio.css') !! }} --}}
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}
</head>
<body>
    @php
        $paciente = $escala->atencion->paciente;
        $filiacion = $escala->atencion->DatosAdicionales->SisFiliacion;

        $fecha = $escala->FechaRegistro;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y h:i');

        use Carbon\Carbon;
        $fechaNacimiento = $escala->atencion->paciente->FechaNacimiento; // Fecha de nacimiento del paciente
        $edad = Carbon::parse($fechaNacimiento)->age; // Calcular la edad

        $edadAnios = $fechaNacimiento->diffInYears($fecha);
        $edadMeses = $fechaNacimiento->diffInMonths($fecha) % 12; // Meses restantes después de los años
        $edadDias = $fechaNacimiento->diffInDays($fecha->copy()->subMonths($fechaNacimiento->diffInMonths($fecha))); // Días restantes después de los meses

        // Construir la salida según la edad
        if ($edadAnios > 0) {
            $edadTexto = "{$edadAnios} años";
            if ($edadMeses > 0) {
                $edadTexto .= " y {$edadMeses} meses";
            }
        } elseif ($edadMeses > 0) {
            $edadTexto = "{$edadMeses} meses";
            if ($edadDias > 0) {
                $edadTexto .= " y {$edadDias} días";
            }
        } else {
            $edadTexto = "{$edadDias} días";
        }

        $genero = $escala->atencion->paciente->IdTipoSexo;

        $puntajeEdad = 0;
        $puntajeGenero = 0;

        if ($edad < 3 && $edad >= 0) {
            $puntajeEdad = 4;
        } elseif ($edad >= 3 && $edad < 7) {
            $puntajeEdad = 3;
        } elseif ($edad >= 7 && $edad < 13) {
            $puntajeEdad = 2;
        } elseif ($edad >= 13) {
            $puntajeEdad = 1;
        } else {
            $puntajeEdad = 0; // Si la edad es inválida
        }

    @endphp
    {{-- TITULO --}}
    <div class="text-center">
        <h2>
            @foreach ($escala->escalaDetalles as $subescala)
                {{ strtoupper($subescala->subescala->Descripcion ?? 'Sin nombre') }}
            @endforeach 
            EN PACIENTES @if ($edad <= 14) PEDIÁTRICOS @else ADULTOS @endif
        </h2>
    </div>
    {{-- SERVICIO Y PACIENTE --}}
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <b>Servicio:</b>&nbsp;{{ $escala->atencion->estanciaActual->servicio->Nombre }}
            </td>
        </tr>
        <tr>
            <td height="20px" style="vertical-align: middle; border: 1px solid black;"><b>Apellidos Y Nombres:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>Edad:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>N° Cama:</b></td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;"><b>N° Historia Clínica:</b></td>
        </tr>
        <tr>
            <td height="20px" style="vertical-align: middle; border: 1px solid black;">{{ $escala->atencion->paciente->ApellidosNombres }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $edadTexto }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $escala->atencion->CamaEgreso->Codigo  }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $paciente->NumeroHistoria }}</td>
        </tr>
    </table>
    <br> <br>
    @foreach ($escala->escalaDetalles as $subescala)

        <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
            <thead>
                <tr>
                    <th colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: {{ $edad <= 14 ? '#f9c368' : '#53a6f0' }};" height="50px"><h2>{{ $subescala->subescala->Descripcion ?? 'Sin nombre' }}</h2></th>
                    <th style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: {{ $edad <= 14 ? '#f9c368' : '#53a6f0' }};">Fecha: <br>
                        <span style="font-size: 12px;"><b>{{$fechaFormateada}} </b></span>
                    </th>
                </tr>
                <tr>
                    <th style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px" height="30px">Nombre de campo</th>
                    <th style="text-align: center; vertical-align: middle; border: 1px solid black;" height="25px" width="400px">Descripción</th>
                    <th style="text-align: center; vertical-align: middle; border: 1px solid black;" height="15px">Puntaje</th>
                </tr>
            </thead>
            <tbody>
                {{-- Mostrar filas adicionales solo para IdSubescala == 3 --}}
                @if ($subescala->IdSubescala == 3)
                {{-- Fila para Rango de Edad --}}
                @php
                    $rangoEdad = '';
                    $puntajeRango = 0;
                    if ($edad < 3) {
                        $rangoEdad = 'MENOS DE 3 AÑOS';
                        $puntajeRango = 4;
                    } elseif ($edad >= 3 && $edad < 7) {
                        $rangoEdad = 'DE 3 - 7 AÑOS';
                        $puntajeRango = 3;
                    } elseif ($edad >= 7 && $edad < 13) {
                        $rangoEdad = 'DE 7 - 13 AÑOS';
                        $puntajeRango = 2;
                    } elseif ($edad >= 13) {
                        $rangoEdad = 'MÁS de 13 AÑOS';
                        $puntajeRango = 1;
                    }
                @endphp

                <tr>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">RANGO EDAD</td>
                    <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="20px" width="500px">{{ $rangoEdad }}</td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $puntajeRango }}</td>
                </tr>

                    {{-- Fila para Género --}}
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">GÉNERO</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px" width="400px">
                            {{ $genero == 1 ? 'HOMBRE' : ($genero == 2 ? 'MUJER' : 'OTRO') }} {{-- Mostrar el género --}}
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="15px">
                            {{ $genero == 1 ? 2 : ($genero == 2 ? 1 : null) }} {{-- Mostrar el puntaje de género --}}
                        </td>
                    </tr>
                @endif
                @foreach ($subescala->camposDetalle as $campo)
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" width="200px">{{ $campo->campo->Descripcion ?? 'Sin nombre' }}</td>
                        <td style="text-align: left; vertical-align: middle; border: 1px solid black;" height="25px" width="400px">{{ $campo->valorCampo->Descripcion ?? 'Sin descripción' }}</td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black;" height="15px">{{ $campo->valorCampo->Valor ?? 'N/A' }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="2" style="font-size: 15px; text-align: center; vertical-align: middle; border: 1px solid black;" height="30px"><b>PUNTAJE TOTAL</b></td>
                    <td style="font-size: 15px; text-align: center; vertical-align: middle; border: 1px solid black;" width="200px"><b>{{ $subescala->Puntaje ?? 'N/A' }}</b></td>
                </tr>
            </tbody>
        </table> <br> <br>
        {{-- Nueva tabla para los rangos --}}
        <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
            <thead>
                <tr>
                    <th style="text-align: center; vertical-align: middle; border: 1px solid black;" width="50%">Descripción del Rango</th>
                    <th style="text-align: center; vertical-align: middle; border: 1px solid black;" width="50%">Rango de Valores</th>
                </tr>
            </thead>
            <tbody>
                @if (isset($subescala->subescala->rangos) && is_iterable($subescala->subescala->rangos) && count($subescala->subescala->rangos) > 0)
                    @foreach ($subescala->subescala->rangos as $rango)
                        @php
                            // Verificar si el puntaje está dentro de este rango
                            $isPuntajeInRange = ($subescala->Puntaje >= $rango->Menor && $subescala->Puntaje <= $rango->Mayor);
                        @endphp
                        <tr>
                            <td style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: {{ $isPuntajeInRange ? $rango->Color : 'transparent' }};">
                                {{ $rango->Descripcion }}
                            </td>
                            <td style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: {{ $isPuntajeInRange ? $rango->Color : 'transparent' }};">
                                {{ $rango->Menor }} - {{ $rango->Mayor }}
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #f8f9fa; font-style: italic;">
                            No hay rangos asociados a esta subescala.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    @endforeach
</body>
</html>