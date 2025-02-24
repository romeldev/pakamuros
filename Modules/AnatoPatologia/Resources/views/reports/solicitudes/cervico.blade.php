<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Citología Cérvico Vaginal</title>

    {{-- importar hce.css --}}
    {{-- {{ !! cssInLine('css/oficio.css') !! }} --}}
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}
    <style>
        .td-sintoma{
            width: 350px;
        }
    </style>
</head>
<body>
    @php
        use Carbon\Carbon;

        $paciente = $solicitude->atencionAnato->paciente;
        $codSeguro = $solicitude->atencionAnato->DatosAdicionales->SisFiliacion->CodigoAsegurado;
        $tipoSeguro = $solicitude->atencionAnato->fuenteFinanciamiento->Descripcion;
        $nombreCompleto = $paciente->nombre_completo;
        $filiacion = $solicitude->atencionAnato->DatosAdicionales->SisFiliacion;
        $fecha = $solicitude->FechaRegistro;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y');
        $usuario = $solicitude->usuario->ApellidosNombres;
        $profesion = $solicitude->usuario->tipoEmpleado->Descripcion;
        // Obtener la fecha de UltimaRegla
        $fechaRegla = $solicitude->detalleCervical->UltimaRegla;

        // Convertir a Carbon si no lo es
        if (!$fechaRegla instanceof Carbon) {
            $fechaRegla = Carbon::parse($fechaRegla);
        }
        // Configurar el idioma a español
        Carbon::setLocale('es');
        // Formatear la fecha en español
        $fechaRuler= $fechaRegla->isoFormat('D [de] MMMM [de] YYYY');
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h1>SOLICITUD DE EXAMEN ANATOPATOLÓGICO</h1>
    </div>

    {{-- <br> --}}
    {{-- DATOS DEL PACIENTE --}}
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>APELLIDOS Y NOMBRES:</b>&nbsp;{{ $nombreCompleto }}
            </td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>{{ strtoupper($paciente->docIdentidad->Descripcion) }}:</b>&nbsp;{{ $paciente->NroDocumento }}
            </td>
        </tr>
        <tr>
            <td colspan="1" height="20px" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>EDAD:</b>&nbsp;{{ $paciente->EdadText }}</td>
            <td colspan="1" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>SEXO:</b>&nbsp;{{ $paciente->sexo->Descripcion }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>N° HISTORIA CLÍNICA:</b>&nbsp;{{ $paciente->NumeroHistoria }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>{{ strtoupper($tipoSeguro) }}:</b>&nbsp;{{ $codSeguro ?: 'S/N' }}</td>
        </tr>
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>DOMICILIO:</b>&nbsp;{{ $paciente->DireccionDomicilio }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>TELÉFONO:</b>&nbsp;{{ $paciente->Telefono }}</td>
        </tr>
    </table>
    <br>
    <table style="margin-bottom: 0px; border: 1px solid black; border-collapse: collapse; background-color: #d3b4fc;" width="100%">
        <tr>
            <td width="80%" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">
                <h2>{{$solicitude->solicitudAnato->Descripcion}}</h2>
            </td>
            <td width="20%" style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha: <br>
                <span style="font-size: 14px;"><b>{{$fechaFormateada}}</b></span>
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: -1px;">
        <tr>
            <!-- Celda para la Tabla 1 -->
            <td style="vertical-align: top; width: 50%; padding: 0px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <th style="text-align: center; border: 1px solid black; background-color: #d8d8d8;">
                            <b><h4>HISTORIA GINECOLÓGICA</h4></b>
                        </th>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                            &nbsp;<b>FECHA DE ÚLTIMA REGLA:</b>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                            &nbsp;{{ $fechaRuler }}
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                            &nbsp;<b>¿ESTÁ EMBARAZADA?</b>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                            &nbsp;{{ $solicitude->detalleCervical->Embarazada == 1 ? 'SI' : 'NO' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                            &nbsp;<b>¿USA ANTICONCEPTIVOS?</b>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                            &nbsp;{{ $solicitude->detalleCervical->UsaAnti == 1 ? 'SI' : 'NO' }}
                        </td>
                    </tr>
                    @if ($solicitude->detalleCervical->UsaAnti == 1)
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                                &nbsp;<b>NOMBRE DEL ANCTICONCEPTIVO꞉
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                                &nbsp;{{ $solicitude->detalleCervical->NombreAnti}}
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                            &nbsp;<b>SIGNOS Y/O SÍNTOMAS ACTUALES:</b>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                            &nbsp;{{ $solicitude->detalleCervical->Sintomas}}
                        </td>
                    </tr>
                </table>
            </td>

            <!-- Celda para la Tabla 2 -->
            <td style="vertical-align: top; width: 50%; padding: 0px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <th style="text-align: center; border: 1px solid black; border-left: 0px; background-color: #d8d8d8;">
                            <b><h4>COLPOSCOPÍA</h4></b>
                        </th>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle; border: 1px solid black; border-left: 0px;" height="20px">
                            &nbsp;<b>¿SE LE REALIZÓ COLPOSCOPÍA?</b>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: middle; border: 1px solid black; border-left: 0px;" height="20px">
                            &nbsp;{{$solicitude->detalleCervical->Colposcopia == 1 ? 'SI' : 'NO'}}
                        </td>
                    </tr>
                    @if ($solicitude->detalleCervical->Colposcopia == 1)
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black; border-left: 0px;" height="20px">
                                &nbsp;<b>FECHA DE COLPOSCOPÍA:</b>
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black; border-left: 0px;" height="20px">
                                &nbsp;{{$solicitude->detalleCervical->FechaColposcopia}}
                            </td>
                        </tr>

                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black; border-left: 0px;" height="20px">
                                &nbsp;<b>RESULTADO DE COLPOSCOPÍA:</b>
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black; border-left: 0px;" height="20px">
                                &nbsp;{{$solicitude->detalleCervical->ResulColposcopia == 1 ? 'NORMAL' : 'ANORMAL'}}
                            </td>
                        </tr>
                            @if ($solicitude->detalleCervical->ResulColposcopia == 0)
                                <tr>
                                    <td style="vertical-align: middle; border: 1px solid black; border-left: 0px;" height="20px">
                                        &nbsp;<b>HALLAZGOS DE COLPOSCOPÍA:</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align: middle; border: 1px solid black; border-left: 0px;" height="20px">
                                        &nbsp;{{$solicitude->detalleCervical->Hallazgos}}
                                    </td>
                                </tr>
                            @endif
                        @endif
                </table>
            </td>
        </tr>
    </table> <br> <br>

    <br><br>
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        {{-- VARIABLES --}}
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="35px">
                <b><h4>PERSONAL RESPONSABLE DE OBTENCIÓN DE MUESTRAS</h4></b>
            </td>
        </tr>
        <tr>
            <td height="20px" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>APELLIDOS Y NOMBRES:</b>&nbsp;{{ $usuario }}
            </td>
        </tr>
        <tr>
            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                &nbsp;<b>PROFESIÓN/CARGO:</b>&nbsp;{{ $profesion }}
            </td>
        </tr>
        <tr>
            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                &nbsp;<b>FECHA DE OBTENCIÓN DE MUESTRA:</b>&nbsp;{{ $fecha }}
            </td>
        </tr>
    </table>
    <br><br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: 10px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
