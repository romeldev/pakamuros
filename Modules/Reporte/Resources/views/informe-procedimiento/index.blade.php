<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>INFORME - PROCEDIMIENTO</title>
    {!! cssInLine('css/oficio.css') !!}
    <style>
        ol.list-bold-marker {
            counter-reset: item;
            list-style: none;
            padding-left: .2em;
        }

            ol.list-bold-marker > li {
            counter-increment: item;
            margin-bottom: 8px;
            position: relative;
            padding-left: 2.4em;
        }

        ol.list-bold-marker > li::before {
            content: counters(item, ".") ". ";
            font-weight: bold;
            position: absolute;
            left: 0;
            width: 2em;
            text-align: right;
            display: inline-block;
        }
    </style>    
</head>

<body>
    @php

        $IdTipoServicio = $orden->IdTipoServicio;
        $atencion = $orden->AtencionProcedimiento;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->Paciente;

        $medicamentos = $orden->RecetasFarm->pluck('Detalles')->flatten()->where('Item.TipoProducto', 0);
        $solicitudes = $orden->RecetasServ->pluck('Detalles')->flatten();
        $procedimientos = $IdTipoServicio == 1 ? $atencion->Procedimientos : $orden->Procedimientos;

        $diagnosticosEgreso = $IdTipoServicio == 1 ? $atencion->DiagnosticosEgresoProc : $orden->DiagnosticosEgresoProc;
        $diagnosticosIngreso = $IdTipoServicio == 1 ? $atencion->DiagnosticosIngresoProc : $orden->DiagnosticosIngresoProc;

        $esCitado = $atencion->DestinoAtencion->Codigo == 'I';


    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <div style="font-size: 22px; padding-bottom: 5px" class="text-bold">INFORME DE PROCEDIMIENTO</div>
    </div>

    <ol class="list list-bold-marker">
        {{-- FILIACION --}}
        <li>
            <div class="text-bold">DATOS DE FILIACIÓN</div>
            <div>
                <table border="0" width="100%">
                    <tr>
                        <td width="50%">
                            <table class="table table-condensed">
                                <tr>
                                    <td class="text-bold" width="100px;">Paciente:</td>
                                    <td>{{ $paciente->ApellidosNombres }}</td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Fecha Nac:</td>
                                    <td>{{ $paciente->FechaNacimiento->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Ubigeo:</td>
                                    <td>{{ $paciente->UbigeoDomicilio }}</td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Domicilio:</td>
                                    <td>{{ $paciente->DireccionDomicilio }}</td>
                                </tr>
                                <tr>
                                    <td class="text-bold">C.Poblado</td>
                                    <td>{{ $paciente->CentroPobladoDomicilio->Nombre }}</td>
                                </tr>
                                
                            </table>
                        </td>
                        <td width="50%">
                            <table class="table table-condensed">
                                <tr>
                                    <td class="text-bold">N° Historia:</td>
                                    <td>
                                        {{ $paciente->NumeroHistoria }}
                                        <span style="padding-left: 20px">
                                            <b>N° Archivo:</b>
                                            {{ $paciente->NumeroArchivo }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Sexo:</td>
                                    <td>
                                        {{ $paciente->Sexo->Descripcion }}
                                        <span style="padding-left: 20px">
                                            <b>Edad:</b>
                                            {{ $atencion->EdadYmdText }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Financ:</td>
                                    <td>
                                        {{ $orden->FuenteFinanciamiento->Descripcion }}
                                        <span style="padding-left: 60px">
                                            <b>Celular:</b>
                                            {{ $paciente->Telefono }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold">Afiliación:</td>
                                    <td>{{ $filiacion->CodigoAsegurado }}</td>
                                </tr>
                                

                            </table>
                        </td>
                    </tr>

                </table>
            </div>
        </li>

        {{-- DATOS DE LA ATENCION --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">DATOS DE LA ATENCIÓN</div>
            <table border="0" width="100%">
                <tr>
                    <td width="50%">
                        <table class="table table-condensed">
                            <tr>
                                <td class="text-bold" width="100px;">Cuenta:</td>
                                <td>{{ $atencion->IdCuenta }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Fecha y hora:</td>
                                <td>{{ $orden->FechaIngreso->format('d/m/Y H:i') ?? '' }}</td>
                            </tr>
                            
                        </table>
                    </td>
                </tr>
                {{-- SOLICITA ---}}
                <tr><td class="text-bold" colspan="2">SOLICITA EL PROCEDIMIENTO</td></tr>
                <tr>
                    <td width="50%">
                        <table class="table table-condensed">
                            <tr>
                                <td class="text-bold">Servicio:</td>
                                <td>{{ $orden->ServicioSolicita->Especialidad->Nombre }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Médico:</td>
                                <td>{{ $orden->MedicoSolicita->Empleado->ApellidosNombres }}</td>
                            </tr>
                        </table>
                    </td>
                    <td width="50%">
                        <table class="table table-condensed">
                            <tr>
                                <td class="text-bold">Consultorio:</td>
                                <td>{{ $orden->ServicioSolicita->Nombre }}</td>
                            </tr>
                            <tr>
                                <td><strong>Colegiatura:</strong> {{ $orden->MedicoSolicita->Colegiatura }}</td>
                                <td><strong>RNE:</strong> {{ $orden->MedicoSolicita->rne }}</td>
                                
                            </tr>
                        </table>
                    </td>
                </tr>
                {{-- REALIZA --}}
                <tr><td class="text-bold" colspan="2">REALIZA EL PROCEDIMIENTO</td></tr>
                <tr>
                    <td width="50%">
                        <table class="table table-condensed">
                            <tr>
                                <td class="text-bold">Servicio:</td>
                                <td>{{ $orden->ServicioAtiende->Especialidad->Nombre }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Médico:</td>
                                <td>{{ $orden->MedicoAtiende->Empleado->ApellidosNombres }}</td>
                            </tr>
                        </table>
                    </td>
                    <td width="50%">
                        <table class="table table-condensed">
                            <tr>
                                <td class="text-bold">Consultorio:</td>
                                <td>{{ $orden->ServicioAtiende->Nombre }}</td>
                            </tr>
                            <tr>
                                <td><strong>Colegiatura:</strong> {{ $orden->MedicoAtiende->Colegiatura }}</td>
                                <td><strong>RNE:</strong> {{ $orden->MedicoAtiende->rne }}</td>  
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

        </li>

        {{-- MOTIVO DEL EXAMEN --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">MOTIVO DEL EXAMEN</div>
            <ol class="list list-bold-marker">
                <li>
                    <div class="text-bold">Diagnóstico(s) de Ingreso</div>
                    <ul class="list">
                        @foreach ($diagnosticosIngreso as $item)
                            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}</li>
                        @endforeach
                    </ul>

                </li>
                <li>
                    <div class="text-bold">Descripción</div>
                    <div>{!! nl2br(e( $orden->DescripcionMotivo)) !!}</div>
                </li>
            </ol>
        </li>

        {{-- PROCEDIMIENRO --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">PROCEDIMIENTO</div>
            <ol class="list list-bold-marker">
                <li>
                    <div class="text-bold">Medicación</div>
                    <ol class="list">
                        @foreach ($medicamentos as $key => $detalle)
                            <li>{{ $detalle->Indicacion2 }}</li>
                        @endforeach
                    </ol>
                </li>

                <li>
                    <div class="text-bold">Procedimientos realizados</div>
                    <ul class="list-none">
                        @foreach ($procedimientos as $detalle)
                            <li>{{ $detalle->Producto->Codigo }} - {{ $detalle->Producto->Nombre }}</li>
                        @endforeach
                    </ul>
                </li>

                <li>
                    <div class="text-bold">Descripción del procedimiento</div>
                    <div>{!! nl2br(e( $orden->DescripcionProcedimiento)) !!}</div>
                </li>
            </ol>
        </li>

        {{-- RESULTADO --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">RESULTADO</div>
            <ol class="list list-bold-marker">
                <li>
                    <div class="text-bold">Diagnóstico(s) de Egreso</div>
                    <ul class="list">
                        @foreach ($diagnosticosEgreso as $item)
                            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}
                            </li>
                        @endforeach
                    </ul>

                </li>
                <li>
                    <div class="text-bold">Descripción</div>
                    <div>{!! nl2br(e( $orden->DescripcionResultado)) !!}</div>
                </li>
                <li>
                    <div class="text-bold">Hallazgo</div>
                    <div>{!! nl2br(e( $orden->Hallazgo)) !!}</div>
                </li>
            </ol>
        </li>

        {{-- ANATOMIA PATOLOGICA --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">SOLICITUDES</div>
            <ol class="list list-bold-marker">
                <li>
                    <div class="text-bold">Anatomía Patológica</div>
                    <ul class="list">
                        @foreach ($orden->SolicitudesAnato as $item)
                            
                            <li>
                                <div class="text-bold">{{ $item->SolicitudAnato->Descripcion }}</div>
                                <div class="text-bold">Datos de muestra</div>
                                <div>
                                    @if( in_array($item->SolicitudAnato->IdTipoSolicitud, [1,2,6]))
                                        {!! nl2br(e(optional($item->DetallesBiospia)->DatosMuestra)) !!}
                                    @endif

                                    @if( in_array($item->SolicitudAnato->IdTipoSolicitud, [4,5]))
                                        {!! nl2br(e(optional($item->DetalleCitologia)->DatosMuestraCito)) !!}
                                    @endif
                                    
                                </div>
                            </li>
                            
                        @endforeach
                    </ul>
                </li>

                <li>
                    <div class="text-bold">Apoyo Dx y Procedimientos</div>
                    <ul class="list">
                        @foreach ($solicitudes as $item)
                            <li>
                                <div><strong>{{ $item->Producto->Codigo }}</strong> {{ $item->Producto->Nombre }}</div>
                            </li>
                        @endforeach
                    </ul>
                </li>
            </ol>

        </li>

        {{-- COMPLICACIONES --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">COMPLICACIONES</div>
                <div style="margin-top: 5px">
                    <label>
                        <input type="checkbox" {{ $orden->Complicacion ? 'checked' : ''}} style="margin: 0 !important">
                        <span>SÍ</span>
                    </label>

                    <label>
                        <input type="checkbox" {{ !$orden->Complicacion ? 'checked' : ''}} style="margin: 0 !important">
                        <span>NO</span>
                    </label>
                <br><br>
                {!! nl2br(e( $orden->ComplicacionText)) !!}
                </div>
        </li>

        {{-- CONDICION --}}
        <!--li style="margin-top: 12px;">
            <div class="text-bold">CONDICIÓN</div>
                <div style="margin-top: 5px">
                    <label>
                        <input type="checkbox" {{ $orden->Condicion == 'E' ? 'checked' : ''}} style="margin: 0 !important">
                        <span>Estable</span>
                    </label>

                    <label>
                        <input type="checkbox" {{ $orden->Condicion == 'RO' ? 'checked' : ''}} style="margin: 0 !important">
                        <span>Requiere Observación</span>
                    </label>

                    <label>
                        <input type="checkbox" {{ $orden->Condicion == 'D' ? 'checked' : ''}} style="margin: 0 !important">
                        <span>Derivado</span>
                    </label>

                    <label>
                        <input type="checkbox" {{ $orden->Condicion == 'OT' ? 'checked' : ''}} style="margin: 0 !important">
                        <span>Otro</span>
                    </label>
                <br><br>
                {!! nl2br(e( $orden->OtraCondicion)) !!}
                </div>
        </li-->


    {{-- RECOMENDACIONES --}}
    <li style="margin-top: 12px;">
        <div style="margin-top: 12px;">
            <strong>RECOMENDACIONES: </strong>
            <div>{!! nl2br(e( $orden->Recomendaciones)) !!}</div>
        </div>
    </li>

    {{-- PRÓXIMA CITA --}}
    @if ($esCitado)
        <li style="margin-top: 12px;">
        <div style="margin-top: 12px;">
            <strong>PRÓXIMA CITA: </strong>
            <div>{{ $atencion->DatosAdicionales->ProximaCita->format('d/m/Y')}}</div>
        </div>
    </li>
    @endif
    

</body>

</html>
