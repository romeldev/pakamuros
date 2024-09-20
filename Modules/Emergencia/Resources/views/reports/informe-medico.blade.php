<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Enfermedad</title>

    {{-- importar hce.css --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/oficio.css') }}"> --}}
    {!! cssInLine('css/oficio.css') !!}
    <style>
        .ml{
            margin-left: 18px
        }
        .cursiva {
            font-style: italic;
        }
    </style>
</head>
<body>
    @php
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;

        $ultimaEvolucion = $atencion->UltimaEvolucion;
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>{{ $title }}</h2>
    </div>

    <br>
    {{-- SERVICIO Y PACIENTE --}}
    <table border="0" width="100%">
        <tr>
            <td width="50%">
                <table class="table table-condensed">
                    <tr>
                        <td class="text-bold" width="80px;">Cuenta</td>
                        <td>{{ $atencion->IdCuenta }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Servicio:</td>
                        <td>{{ $ultimaEvolucion->Servicio->Nombre }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Fecha:</td>
                        <td>{{ $ultimaEvolucion->Fecha->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Cama:</td>
                        <td>{{ $ultimaEvolucion->Estancia->Cama->Codigo?? '---' }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Financ.</td>
                        <td>{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table class="table table-condensed">
                    <tr>
                        <td class="text-bold" width="100px;">Paciente:</td>
                        <td>{{ $paciente->ApellidosNombres }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100px;">N° Historia:</td>
                        <td>
                            {{ $paciente->NumeroHistoria }}
                            <span style="padding-left: 20px">
                                <b>N° Archivo</b>
                                {{ $paciente->NumeroArchivo }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold">Sexo:</td>
                        <td>{{ $paciente->Sexo->Descripcion }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Edad:</td>
                        <td>{{ $paciente->EdadText }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Filiación:</td>
                        <td>{{ $filiacion->CodigoAsegurado }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <br>

</body>
</html>
