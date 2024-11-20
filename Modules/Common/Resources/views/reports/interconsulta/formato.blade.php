<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Interconsulta</title>

    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}

    <style>
        .firma {
            min-width: 220px;
            /* background: red; */
            display: inline-block;
            border-top: 1px solid black;
            margin-top: 100px;
            font-weight: bold;
        }

        .respuesta {
            border: 1px solid rgb(156, 156, 156);
            padding: 10px;
            height: 400px;
            /* radio */
            border-radius: 10px;
        }
    </style>
</head>
<body>
    @php
        $paciente = $interconsulta->Paciente;
        $atencion = $interconsulta->Evolucion->Atencion;



    @endphp

    {{-- INTERCONSULTA --}}
    <div class="text-center">
        <h2>INTERCONSULTA N°{{$interconsulta->IdInterconsulta }}</h2>
    </div>

    <div>
        <table class="table">
            <tr>
                <td style="width: 16.5%"></td>
                <td style="width: 16.5%"></td>
                <td style="width: 16.5%"></td>
                <td style="width: 16.5%"></td>
                <td style="width: 16.5%"></td>
                <td style="width: 16.5%"></td>
            </tr>
            <tr>
                <td colspan="3"> <b>PACIENTE:</b> {{ $paciente->ApellidosNombres }}</td>
                <td colspan="3">
                    <b>EDAD:</b> {{ $paciente->EdadText }}
                    <b style="margin-left: 20px">SEXO:</b> {{ $paciente->Sexo->Descripcion }}
                </td>
            </tr>
            <tr>
                <td colspan="3"><b>SEGURO:</b> {{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
                <td colspan="3"><b>N°.H.C:</b> {{ $paciente->NumeroHistoria }}</td>
            </tr>
            <tr>
                <td colspan="3"><b>DEPARTAMENTO:</b> {{ $interconsulta->EspecialidadSolicitada->Departamento->Nombre }}</td>
                <td colspan="3"><b>SERVICIO:</b> {{ $interconsulta->Servicio->Nombre }} </td>
            </tr>
            <tr>
                <td colspan="3"><b>ESPECIALIDAD SOLICITADA:</b> {{ $interconsulta->EspecialidadSolicitada->Nombre }}</td>
                <td colspan="3">
                    <b>FECHA:</b> {{ $interconsulta->FechaSolicitud->format('d/m/Y') }}
                    <b style="margin-left: 20px">HORA:</b> {{ $interconsulta->FechaSolicitud->format('H:i') }}
                </td>
            </tr>
            <tr>
                <td colspan="6"><b>MOTIVO:</b> {{ $interconsulta->MotivoInterconsulta->Descripcion }}</td>
            </tr>
            <tr>
                <td colspan="6"><b>RESUMEN:</b> <br> {!! nl2br(e($interconsulta->Resumen)) !!}</td>
            </tr>
            <tr>
                <td colspan="2" class="text-center">
                    <span class="firma" style="padding-bottom: 20px">
                        FIRMA Y SELLO <br>
                        MÉDICO CONSULTANTE
                    </span>
                </td>
                <td colspan="2"></td>
                <td colspan="2" class="text-center">
                    <span class="firma" style="padding-bottom: 20px">
                        FIRMA Y SELLO <br>
                        MÉDICO INTERCONSULTANTE <br>
                        <div class="text-left" style="padding-left: 10px">Fecha y Hora:</div>
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <hr>
    <br>
    <br>
    {{-- RESPUESTA --}}
    <div class="text-center">
        <h2>RESPUESTA</h2>
    </div>

    <div>
        <table class="table">
            <tr>
                <td style="width: 16.5%"></td>
                <td style="width: 16.5%"></td>
                <td style="width: 16.5%"></td>
                <td style="width: 16.5%"></td>
                <td style="width: 16.5%"></td>
                <td style="width: 16.5%"></td>
            </tr>
            <tr>
                <td colspan="4"> <b>ESPECIALIDAD:</b> {{ $interconsulta->EspecialidadSolicitada->Nombre }}</td>
                <td> <b>FECHA:</b> </td>
                <td> <b>HORA:</b> </td>
            </tr>
            <tr>
                <td colspan="6">
                    <div class="respuesta">

                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="2" class="text-center">
                    <span class="firma" style="padding-bottom: 20px">
                        FIRMA Y SELLO <br>
                        MÉDICO INTERCONSULTANTE
                    </span>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
