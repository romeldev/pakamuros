<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        {{ $solicitude->solicitudAnato->Descripcion }}
    </title>

    {{-- importar hce.css --}}
    {{-- {{ !! cssInLine('css/oficio.css') !! }} --}}
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}
</head>
<body>
    @php
        use Carbon\Carbon;
        $tipoSoli = $solicitude->IdTipoSolicitud;
        $paciente = $solicitude->atencionAnato->paciente;
        $codSeguro = $solicitude->atencionAnato->DatosAdicionales->SisFiliacion->CodigoAsegurado;
        $tipoSeguro = $solicitude->atencionAnato->fuenteFinanciamiento->Descripcion;
        $nombreCompleto = $paciente->nombre_completo;
        $filiacion = $solicitude->atencionAnato->DatosAdicionales->SisFiliacion;
        $fecha = $solicitude->FechaRegistro;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y H:i');
        $usuario = $solicitude->usuario->ApellidosNombres;
        $profesion = $solicitude->usuario->tipoEmpleado->Descripcion;
        if ($tipoSoli == 3) {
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
        }
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h1>SOLICITUD DE EXAMEN ANATOPATOMOLÓGICO</h1>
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
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td width="80%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d3b4fc;" height="35px">
                <h2>{{$solicitude->solicitudAnato->Descripcion}} 
                    @if($solicitude->Correlativo != null) [{{ $solicitude->Correlativo }}]
                    @endif
                </h2>
            </td>
            <td width="20%" colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d3b4fc;">Fecha: <br>
                <span style="font-size: 14px;"><b>{{$fechaFormateada}}</b></span>
            </td>
        </tr>
    </table>
    
        <table style="width: 100%; border-collapse: collapse; margin-top: -1px;">
            <tr>
                <td colspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="35px">
                    <b><h4>DIAGNÓSTICOS MÉDICOS - CLÍNICOS</h4></b>
                </td>
            </tr>

            @if ($solicitude->IdDiagnostico != null)
                <tr>
                    <th width="10%" style="text-align: center; vertical-align: middle; border: 1px solid black; padding: 5px; background-color: #f0f0f0;" height="25px">
                        CIE 10
                    </th>
                    <th style="text-align: center; vertical-align: middle; border: 1px solid black; padding: 5px; background-color: #f0f0f0;" height="25px">
                        Diagnóstico
                    </th>
                    <th width="20%" style="text-align: center; vertical-align: middle; border: 1px solid black; padding: 5px; background-color: #f0f0f0;" height="25px">
                        Tipo
                    </th>
                    <th width="15%" style="text-align: center; vertical-align: middle; border: 1px solid black; padding: 5px; background-color: #f0f0f0;" height="25px">
                        N° Muestras
                    </th>
                </tr>
                {{-- @foreach ($solicitude->detallesBiospia->diagnosticos as $diagnostico) --}}
                    <tr>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black; padding-left: 5px" height="20px">
                            {{ $solicitude->diagnosticos->CodigoCIE10 }}
                        </td>
                        <td style="vertical-align: middle; border: 1px solid black; padding-left: 5px" height="20px">
                            {{ $solicitude->diagnosticos->Descripcion }}
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black; padding-left: 5px" height="20px">
                            @if($solicitude->atencionAnato && $solicitude->atencionAnato->diagnosticos->isNotEmpty())
                                @foreach($solicitude->atencionAnato->diagnosticos as $diagnostico)
                                    @if($diagnostico->IdDiagnostico == $solicitude->IdDiagnostico)
                                        {{ $diagnostico->tipo->Descripcion }}
                                    @endif
                                @endforeach
                            @else
                                N/A
                            @endif
                        </td>
                        <td style="text-align: center; vertical-align: middle; border: 1px solid black; padding-left: 5px" height="20px">
                            {{ $solicitude->Cantidad }}
                        </td>
                    </tr>
                {{-- @endforeach --}}
            @else
                <tr>
                    <td colspan="3" style="vertical-align: middle; border: 1px solid black; padding-left: 5px" height="35px">
                        No hay exámenes registrados.
                    </td>
                </tr>
            @endif
    @if ($tipoSoli == 1 || $tipoSoli == 2 || $tipoSoli == 6)
            <tr><td style="border-left: 1px solid white; border-right: 1px solid white;"><br></td></tr>
            {{-- VARIABLES --}}
            <tr>
                <td colspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="35px">
                    <b><h4>MOTIVO DE {{$solicitude->solicitudAnato->Descripcion}}</h4></b>
                </td>
            </tr>
            <tr>
                <td colspan="4" style="vertical-align: middle; border: 1px solid black; padding-left: 5px" height="50px">
                    {{ $solicitude->detallesBiospia->MotivoEstudio }}
                </td>
            </tr>
            {{-- VARIABLES --}}
            <tr>
                <td colspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="35px">
                    <b><h4>DATOS CLÍNICOS, ENDOSCÓPICOS Y/O IMAGENOLÓGICOS DE IMPORTANCIA</h4></b>
                </td>
            </tr>
            <tr>
                <td colspan="4" style="vertical-align: middle; border: 1px solid black; padding-left: 5px" height="50px">
                    {{ $solicitude->detallesBiospia->DatosClinicos }}
                </td>
            </tr>
            {{-- VARIABLES --}}
            <tr>
                <td colspan="4" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="35px">
                    <b><h4>DATOS DE MUESTRA</h4></b>
                </td>
            </tr>
            <tr>
                <td colspan="4" style="vertical-align: middle; border: 1px solid black; padding-left: 5px" height="50px">
                    {{ $solicitude->detallesBiospia->DatosMuestra }}
                </td>
            </tr>
        </table>
    @endif
    @if ($tipoSoli == 4 || $tipoSoli == 5)
        <table style="width: 100%; border-collapse: collapse; margin-top: -1px;">
            @if ($solicitude->detalleCitologia->DatosMuestraCito != null)
            <tr>
                <td colspan="2" style="vertical-align: top; width: 100%; padding: 0px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <th style="text-align: center; border: 1px solid black; padding: 5px; background-color: #d8d8d8;">
                                <b><h4>DATOS DE LA MUESTRA</h4></b>
                            </th>
                        </tr>
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                                &nbsp;{{ $solicitude->detalleCitologia->DatosMuestraCito }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            @endif
            <tr>
                <!-- Celda para la Tabla 1 -->
                <td style="vertical-align: top; width: 50%; padding: 0px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <th style="text-align: center; border: 1px solid black; padding: 10px; background-color: #d8d8d8;">
                                <b><h4>DATOS CLÍNICOS DE IMPORTANCIA</h4></b>
                            </th>
                        </tr>
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                                &nbsp;<b>TIEMPO DE ENFERMEDAD:</b>
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                                &nbsp;{{ $solicitude->detalleCitologia->TiempoEnf }}
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                                &nbsp;<b>SIGNOS Y SÍNTOMAS PRINCIPALES:</b>
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                                &nbsp;{{ $solicitude->detalleCitologia->SintPrincipal }}
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                                &nbsp;<b>RELATO CRONOLÓGICO BREVE DE ENFERMEDAD:</b>
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                                {{ $solicitude->detalleCitologia->RelatoEnf }}
                            </td>
                        </tr>
                    </table>
                </td>
                <!-- Celda para la Tabla 2 -->
                <td style="vertical-align: top; width: 50%; padding: 0px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <th style="text-align: center; border: 1px solid black; border-left: 0px; padding: 10px; background-color: #d8d8d8;">
                                <b><h4>DATOS IMAGENOLÓGICOS DE IMPORTANCIA</h4></b>
                            </th>
                        </tr>
                        @if ($solicitude->detalleCitologia && $solicitude->detalleCitologia->examenes->count() > 0)
                            @foreach ($solicitude->detalleCitologia->examenes as $examen)
                                <tr>
                                    <td style="vertical-align: middle; border: 1px solid black; border-left: 0px;" height="20px">
                                        &nbsp;<b>{{ $examen->Descripcion }}:</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align: middle; border: 1px solid black; border-left: 0px;" height="20px">
                                        &nbsp;{{ $examen->Comentario ?? 'Sin comentario' }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td style="vertical-align: middle; border: 1px solid black; border-left: 0px;" height="20px">
                                    &nbsp;No hay exámenes registrados.
                                </td>
                            </tr>
                        @endif
                    </table>
                </td>
            <tr>
        </table>
    @endif
    @if ($tipoSoli == 3)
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
        </table>
    @endif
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
    <!-- Añade esta sección para el código de barras -->
    <br><br>
    <div style="text-align: center;">
        <h4>CÓDIGO DE MUESTRA</h4>
        <div style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">
            {{ $solicitude->CodigoMuestra }}
        </div>
        <!-- Mostrar la imagen del código de barras generado en PHP -->
        <img src="data:image/png;base64,{{ $barcodeImage }}" alt="Código de barras" style="width: 100%; max-width: 300px; height: auto;">
        <div style="font-size: 10px; margin-top: 5px;">
            {{ $nombreCompleto }} 
            @if ($solicitude->Correlativo != null)
                - {{ $solicitude->Correlativo }}
            @endif 
        </div>
    </div>
    {{-- <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: 10px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DEL ASISTENTE RESPONSABLE</td>
        </tr>
    </table> --}}
</body>
</html>
