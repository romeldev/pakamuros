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
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;
        
        $datosAdicionales = $atencion->AtencionProcedimientoDatosAdicionales;

        $medicamentos = $atencion->RecetasFarm->pluck('Detalles')->flatten()->where('Item.TipoProducto', 0);
        $procedimientos = $atencion->Procedimientos;

        $atencionSolicitante = $atencion->AtencionSolicitud;

    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <div style="font-size: 22px; padding-bottom: 5px" class="text-bold">INFROME DE PROCEDIMIENTO DE XXXXXXXXXXX</div>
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
                                        {{ $atencion->FuenteFinanciamiento->Descripcion }}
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
                                <td>{{ $atencion->FechaHoraIngreso2 ?? '' }}</td>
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
                                <td>{{ $atencionSolicitante->ServicioIngreso->Especialidad->Nombre }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Médico:</td>
                                <td>{{ $atencionSolicitante->MedicoIngreso->Empleado->ApellidosNombres }}</td>
                            </tr>
                        </table>
                    </td>
                    <td width="50%">
                        <table class="table table-condensed">
                            <tr>
                                <td class="text-bold">Consultorio:</td>
                                <td>{{ $atencionSolicitante->ServicioIngreso->Nombre }}</td>
                            </tr>
                            <tr>
                                <td><strong>Colegiatura:</strong> {{ $atencionSolicitante->MedicoIngreso->Colegiatura }}</td>
                                <td><strong>RNE:</strong> {{ $atencionSolicitante->MedicoIngreso->rne }}</td>
                                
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
                                <td>{{ $atencion->ServicioIngreso->Especialidad->Nombre }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Médico:</td>
                                <td>{{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}</td>
                            </tr>
                        </table>
                    </td>
                    <td width="50%">
                        <table class="table table-condensed">
                            <tr>
                                <td class="text-bold">Consultorio:</td>
                                <td>{{ $atencion->ServicioIngreso->Nombre }}</td>
                            </tr>
                            <tr>
                                <td><strong>Colegiatura:</strong> {{ $atencion->MedicoIngreso->Colegiatura }}</td>
                                <td><strong>RNE:</strong> {{ $atencion->MedicoIngreso->rne }}</td>  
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
                        @foreach ($atencion->DiagnosticosIngresoImg as $item)
                            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}</li>
                        @endforeach
                    </ul>

                </li>
                <li>
                    <div class="text-bold">Descripción</div>
                    <div>{!! nl2br(e( $datosAdicionales->DescripcionMotivo)) !!}</div>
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
                    <div>{!! nl2br(e( $datosAdicionales->DescripcionProcedimiento)) !!}</div>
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
                        @foreach ($atencion->DiagnosticosEgresoImg as $item)
                            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}
                            </li>
                        @endforeach
                    </ul>

                </li>
                <li>
                    <div class="text-bold">Descripción</div>
                    <div>{!! nl2br(e( $datosAdicionales->DescripcionResultado)) !!}</div>
                </li>
            </ol>
        </li>

        {{-- ANATOMIA PATOLOGICA --}}
        <li style="margin-top: 12px;">
            <div class="text-bold">ANATOMÍA PATOLÓGICA</div>
            @foreach ($atencion->SolicitudesAnato as $item)
                <ol class="list list-bold-marker">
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
                </ol>

            @endforeach
        </li>


    {{-- RECOMENDACIONES --}}
    <li style="margin-top: 12px;">
        <div style="margin-top: 12px;">
            <strong>RECOMENDACIONES: </strong>
            <div>{!! nl2br(e( $datosAdicionales->Recomendaciones)) !!}</div>
        </div>
    </li>

</body>

</html>
