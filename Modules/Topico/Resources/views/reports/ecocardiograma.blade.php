<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        INFORME ECOCARDIOFRÁFICO
    </title>

    {{-- importar hce.css --}}
    {{-- {{ !! cssInLine('css/oficio.css') !! }} --}}
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}
</head>
<body>
    @php
        use Carbon\Carbon;
        $tipoSoli = $ecocardiograma->IdTipoSolicitud;
        $paciente = $ecocardiograma->atencionEco->paciente;
        $peso = 0;
        // Verificar si existe triajeCe para esa IdAtencion
        if ($ecocardiograma->atencionEco->triajeCe && $ecocardiograma->atencionEco->triajeCe->exists) {
            $peso = $ecocardiograma->atencionEco->triajeCe->TriajePeso;
        }
        // Verificar si existe triajeIngreso (tiene prioridad sobre triajeCe)
        if ($ecocardiograma->atencionEco->triajeIngreso && $ecocardiograma->atencionEco->triajeIngreso->exists) {
            $peso = $ecocardiograma->atencionEco->triajeIngreso->signosVitales->Peso;
        }
        $fechaNacimiento = $ecocardiograma->atencionEco->paciente->FechaNacimiento; // Fecha de nacimiento del paciente
        $edad = Carbon::parse($fechaNacimiento)->age; // Calcular la edad
        $codSeguro = $ecocardiograma->atencionEco->DatosAdicionales->SisFiliacion->CodigoAsegurado;
        $tipoSeguro = $ecocardiograma->atencionEco->fuenteFinanciamiento->Descripcion;
        $nombreCompleto = $paciente->nombre_completo;
        $filiacion = $ecocardiograma->atencionEco->DatosAdicionales->SisFiliacion;
        $fecha = $ecocardiograma->FechaRegistro;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y H:i');
        $usuario = $ecocardiograma->usuario->ApellidosNombres;
        $profesion = $ecocardiograma->usuario->tipoEmpleado->Descripcion;
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h1>INFORME ECOCARDIOFRÁFICO @if ($edad <= 14) PEDIÁTRICO @else ADULTO @endif</h1>
    </div>

    {{-- <br> --}}
    {{-- DATOS DEL PACIENTE --}}
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>PACIENTE:</b>&nbsp;{{ $nombreCompleto }}
            </td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>{{ strtoupper($paciente->docIdentidad->Descripcion) }}:</b>&nbsp;{{ $paciente->NroDocumento }}
            </td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>SEXO:</b>&nbsp;{{ $paciente->sexo->Descripcion }}</td>
        </tr>
        <tr>
            <td colspan="2" height="20px" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>EDAD:</b>&nbsp;{{ $paciente->EdadText }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>PESO:</b>&nbsp;{{ $peso }} Kg.</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>N° H. CLÍNICA:</b>&nbsp;{{ $paciente->NumeroHistoria }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>{{ strtoupper($tipoSeguro) }}:</b>&nbsp;{{ $codSeguro ?: 'S/N' }}</td>
        </tr>
        <tr>
            <td colspan="6" height="20px" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>DOMICILIO:</b>&nbsp;{{ $paciente->DireccionDomicilio }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>TELÉFONO:</b>&nbsp;{{ $paciente->Telefono }}</td>
        </tr>
    </table>
    <!-- Añade esta sección -->
    <br>
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <!-- Cabecera -->
        <tr>
            <td colspan="2" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <h4>MEDICIONES</h4>
            </td>
            <td colspan="1" width="16%" style="position: relative; height: 60px; border: 1px solid black;">
                <!-- Línea diagonal: de superior derecha a inferior izquierda -->
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none;">
                    <svg width="100%" height="102%">
                        <!-- x1="100%" y1="0" => arriba a la derecha -->
                        <!-- x2="0" y2="100%" => abajo a la izquierda -->
                        <line x1="0" y1="0" x2="100%" y2="100%" stroke="black" stroke-width="1" />
                    </svg>
                </div>

                <!-- Texto superior derecho -->
                <div style="position: absolute; top: 2px; right: 4px; font-size: 12px;">
                    Peso (Kg)
                </div>

                <!-- Texto inferior izquierdo -->
                <div style="position: absolute; bottom: 2px; left: 4px; font-size: 12px;">
                    mm
                </div>
            </td>

            <td colspan="1" width="10%" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <h4>0 - 5</h4>
            </td>
            <td colspan="1" width="10%" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <h4>5 - 11</h4>
            </td>
            <td colspan="1" width="10%" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <h4>11 - 22</h4>
            </td>
            <td colspan="1" width="10%" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <h4>23 - 45</h4>
            </td>
            <td colspan="1" width="10%" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <h4>45 - 47</h4>
            </td>
        </tr>
        <!-- 1° fila Séptum Interventricular -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;Séptum Interventricular
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong>4,1</strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                2 - 4
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                3 - 6
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                5 - 7
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                6 - 8
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                7 - 8
            </td>
        </tr>
        <!-- 2° fila Diámetro V. I. en Diástole -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;Diámetro V. I. en Diástole
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong>24,7</strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                12 - 14
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                < 32
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                24 - 38
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                33 - 47
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                37 - 49
            </td>
        </tr>
        <!-- 3° fila Diámetro V. I. en Sístole -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;Diámetro V. I. en Sístole
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong>16,5</strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                 
            </td>
        </tr>
        <!-- 4° fila Pared Posterior de V. I. -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;Pared Posterior de V. I.
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong>4,9</strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                2 - 4
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                3 - 6
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                5 - 7
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                6 - 8
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                7 - 6 {{-- a evaluar --}}
            </td>
        </tr>
        <!-- 5° fila Ventrículo Derecho -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;Ventrículo Derecho
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong></strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                10 - 17
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                7 - 15
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                7 - 15 
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                7 - 18 
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                8 - 17 
            </td>
        </tr>
        <!-- 6° fila Raíz de Aorta -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;Raíz de Aorta
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong>12</strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                7 - 13
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                < 17
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                13 - 32
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                17 - 27
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                17 - 27
            </td>
        </tr>
        <!-- 7° fila Aurícula Izquierda -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;Aurícula Izquierda
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong>18,4</strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                6 - 13
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                < 23
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                17 - 27
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                19 - 30
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                21 - 30
            </td>
        </tr>
        <!-- 8° fila Apertura Aórtica -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;Apertura Aórtica
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong>9,7</strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                4 - 7
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                6 - 12
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                9 - 15
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                12 - 19
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                14 - 28
            </td>
        </tr>
        <!-- 9° fila Aorta Descendente -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;Aorta Descendente
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong></strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
        </tr>
        <!-- 10° fila A. Pulmonar (Tronco) -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;A. Pulmonar (Tronco)
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong>13,4</strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
        </tr>
        <!-- 11° fila A. Pulmonar (Rama Derecha) -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;A. Pulmonar (Rama Derecha)
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong>7,3</strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
        </tr>
        <!-- 12° fila A. Pulmonar (Rama Izquierda) -->
        <tr>
            <td colspan="2" height="15px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                &nbsp;A. Pulmonar (Rama Izquierda)
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <strong>7,5</strong>
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
            <td colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                
            </td>
        </tr>
    </table>
    <br>
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <!-- Celda para la Tabla 1 -->
            <td style="vertical-align: top; width: 50%; padding: 0px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <th height="20px" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <h4>ANÁLISIS SEGMENTARIO</h4>
                        </th>
                    </tr>
                    <tr>
                        <td height="25px" width="50%" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <strong>Sección</strong> 
                        </td>
                        <td height="25px" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                            <strong>Comentario</strong> 
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Situs</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                {{ $ecocardiograma->Situs }}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Concordancia A-V</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                {{ $ecocardiograma->ConcordanciaAV }}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Concordancia V-A</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                {{ $ecocardiograma->ConcordanciaVA }}
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Venas Pulmonares</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Venas Sistémicas</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Séptum Interarterial</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Séptum Interventricular</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Comunicación Ao-Pulmonar</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                {{ $ecocardiograma->ComunicacionAO }}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Válvula Tricúspide</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Válvula Pulmonar</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Válvula Mitral</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Válvula Aórtica</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Aurícula Derecha</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Ventrículo Derecho</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Aurícula Izquierda</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Ventrículo Izquierdo</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Arterias Coronarias</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                {{ $ecocardiograma->ArteriasCoronarias }}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <strong>&nbsp;Pericardio</strong> 
                        </td>
                        <td height="20px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                            <div style="margin-left: 4px;">
                                <strong></strong> 
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
            <!-- Celda para la Tabla 2 -->
            <td style="vertical-align: top; width: 50%; padding: 0px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <th height="20px" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black; border-left: 0px;">
                            <h4>EVALUACIÓN DOPPLER</h4>
                        </th>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <br>
</body>
</html>
