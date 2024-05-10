<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Historia de Emergencia</title>

    {{-- importar hce.css --}}
    <link rel="stylesheet" href="{{ asset('css/hce.css') }}">
</head>
<body>
    @php
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;
        $triaje = $atencion->triajeIngreso;

        $sv = $triaje->ingreso->signosVitales;

        $historia = $atencion->historiaEmergencia;

        $ef = $historia->ExamenFisico?? [];

        $diagnosticosIngreso = $evolucion->EvolucionDiagnosticos;

        $examenesAuxiliares = $evolucion->RecetasDetallesServ;

        $medicamentos = $evolucion->RecetasDetallesFarm;
        $prescripciones = $evolucion->PrescripcionItems;

        $interconsultas = $evolucion->Interconsultas;

        $diagnosticosEgreso = $atencion->AtencionDiagnosticosEgreso;

        $procedimientos = $evolucion->Procedimientos;
    @endphp

    {{-- ADMISION Y PACIENTE --}}
    <table border="0" width="100%">
        <tr>
            <td width="50%">
                <table class="table table-padding">
                    <tr>
                        <td class="text-bold" width="170px;">Cuenta</td>
                        <td>{{ $atencion->IdCuenta }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Financiamiento</td>
                        <td>{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Apellidos y Nombres</td>
                        <td>{{ $paciente->ApellidosNombres }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Fecha Ingreso</td>
                        <td>{{ $atencion->FechaIngreso->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Hora Ingreso</td>
                        <td>{{ $atencion->HoraIngreso }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Consultorio Medico</td>
                        <td>{{ $atencion->ServicioIngreso->Nombre }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Prioridad</td>
                        <td>{{ $atencion->Gravedad->Descripcion }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Acompañante</td>
                        <td>{{ $atencion->DatosAdicionales->NombreAcompaniante }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Codigo del asegurado</td>
                        <td>{{ $filiacion->CodigoAsegurado }}</td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table class="table table-padding">
                    <tr>
                        <td class="text-bold" width="100px;">Nro Historia</td>
                        <td>{{ $paciente->NroHistoriaClinica }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">{{ $paciente->DocIdentidad->Descripcion }}</td>
                        <td>{{ $paciente->NroDocumento }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Sexo</td>
                        <td>{{ $paciente->Sexo->Descripcion }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Edad</td>
                        <td>{{ $paciente->EdadText }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">F.Nacimiento</td>
                        <td>{{ $paciente->FechaNacimiento? $paciente->FechaNacimiento->format('d/m/Y'): null }}</td>
                    </tr>
        
                    <tr>
                        <td class="text-bold">Telefono</td>
                        <td>{{ $paciente->Telefono }}</td>
                    </tr>
        
                    <tr>
                        <td class="text-bold">Ubigeo</td>
                        <td>{{ $paciente->UbigeoDomicilio }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">C.Poblado</td>
                        <td>{{ $paciente->CentroPobladoDomicilio->Nombre }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Direccion</td>
                        <td>{{ $paciente->DireccionDomicilio }}</td>
                    </tr>
        
                </table>
            </td>
        </tr>
    </table>

    <br>
    {{-- ANAMNESIS/ENFERMEDAD ACTUAL --}}
    <div>
        <div class="text-bold mb-1">ANAMNESIS/ENFERMEDAD ACTUAL</div>
        <table class="table table-border table-padding">
            <tr>
                <td class="text-bold" width="160">Motivo de consulta:</td>
                <td>{{ $evolucion->Motivo }}</td>
            </tr>
            <tr>
                <td class="text-bold">Tiempo de efermedad:</td>
                <td>{{ $evolucion->TiempoEnfermedad }}</td>
            </tr>
            <tr>
                <td class="text-bold">Relato:</td>
                <td>{{ $evolucion->Relato }}</td>
            </tr>
        </table>
    </div>

    <br>
    {{-- ANTECEDENTES IMPORTANTES --}}
    <table class="table">
        <tr>
            <td width="50%">
                <b>ANTECEDENTES IMPORTANTES:</b> <br>
                {{ $evolucion->Antecedentes }}
            </td>
            <td>
                <b>RAMS:</b> {{ $evolucion->Extras['Rams']?? '' }} <br>
                <b>TRANSFUSIONES:</b> {{ $evolucion->Extras['Transfusiones']?? '' }}
            </td>
        </tr>
    </table>

    <br>
    {{-- SIGNOS VITALES --}}
    <div>
        <div class="text-bold mb-1">SIGNOS VITALES</div>
        <table class="table table-border table-padding">
            <tr>
                <td class="text-center text-bold">PA</td>
                <td class="text-center text-bold">FC</td>
                <td class="text-center text-bold">FR</td>
                <td class="text-center text-bold">SAT02</td>
                <td class="text-center text-bold">TEMP</td>
                <td class="text-center text-bold">PESO</td>
                <td class="text-center text-bold">TALLA</td>
            </tr>
            <tr>
                <td class="text-center">{{ $sv->Presion?? '' }}</td>
                <td class="text-center">{{ $sv->Fc?? '' }}</td>
                <td class="text-center">{{ $sv->Fr?? '' }}</td>
                <td class="text-center">{{ $sv->Sato2?? '' }}</td>
                <td class="text-center">{{ $sv->Temp?? '' }}</td>
                <td class="text-center">{{ $sv->Peso?? '' }}</td>
                <td class="text-center">{{ $sv->Talla?? '' }}</td>
            </tr>
        </table>
    </div>

    <br>
    {{-- EXAMEN FÍSICO --}}
    <div>
        <div class="text-bold mb-1">EXAMEN FÍSICO</div>
        <table class="table table-border table-padding">
            <tr>
                <td class="text-bold" width="120">General:</td>
                <td>{{ $ef['EFGeneral']?? '' }}</td>
            </tr>
            <tr>
                <td class="text-bold">Respiratorio:</td>
                <td>{{ $ef['EFRespiratorio']?? '' }}</td>
            </tr>
            <tr>
                <td class="text-bold">Cardiovascular:</td>
                <td>{{ $ef['EFCardiovascular']?? '' }}</td>
            </tr>
            <tr>
                <td class="text-bold">Abdomen:</td>
                <td>{{ $ef['EFAbdomen']?? '' }}</td>
            </tr>
            <tr>
                <td class="text-bold">Neurologico:</td>
                <td>{{ $ef['EFNeurologico']?? '' }}</td>
            </tr>
            <tr>
                <td class="text-bold">Genitourinario:</td>
                <td>{{ $ef['EFGenitourinario']?? '' }}</td>
            </tr>
            <tr>
                <td class="text-bold">Otros:</td>
                <td>{{ $ef['Otros']?? '' }}</td>
            </tr>
        </table>
    </div>

    <br>
     <!-- DIAGNÓSTICOS DE INGRESO -->
    <div>
        <div class="text-bold mb-1">DIAGNÓSTICOS INGRESO</div>
        <table class="table table-border table-padding">
            <tr>
                <td class="text-bold text-center" width="80">CIE-10</td>
                <td class="text-bold">DESCRIPCIÓN</td>
                <td class="text-bold text-center" width="35">D</td>
                <td class="text-bold text-center" width="35">P</td>
                <td class="text-bold text-center" width="35">R</td>
            </tr>

            @foreach ($diagnosticosIngreso as $item)
                <tr class="text-center">
                    <td>{{ $item->Diagnostico->Codigo }}</td>
                    <td class="text-left">{{ $item->Diagnostico->Descripcion }}</td>
                    <td>
                        {{$item->SubClasificacionDx->Codigo=='D'? 'X': ''}}
                    </td>
                    <td>
                        {{$item->SubClasificacionDx->Codigo=='P'? 'X': ''}}
                    </td>
                    <td>
                        {{$item->SubClasificacionDx->Codigo=='R'? 'X': ''}}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>

    <div style="page-break-after: always;"></div>
        <br>
        {{-- EXAMENES AUXILIARES --}}
        <div>
            <div class="text-bold mb-1">EXAMENES AUXILIARES</div>
            <table class="table table-border table-padding">
                <tr class="text-bold text-center">
                    <td width="80">CÓDIGO</td>
                    <td class="text-left">DESCRIPCIÓN</th>
                    <td width="140">ÁREA</td>
                    <td width="80">CANTIDAD</td>
                </tr>

                @foreach ($examenesAuxiliares as $item)
                    <tr class="text-center">
                        <td>{{ $item->Item->Codigo }}</td>
                        <td class="text-left">{{ $item->Item->Nombre }}</td>
                        <td>{{ $item->RecetaServ->PuntoCarga->Descripcion }}</td>
                        <td>{{ $item->CantidadPedida }}</td>
                    </tr>
                @endforeach
            </table>
        </div>

        <br>
        {{-- TRATAMIENTO --}}
        <div>
            <div class="text-bold mb-1">TRATAMIENTO</div>
            <table class="table table-border table-padding">
                @php $index = 0; @endphp

                {{-- PRESCRIPCION --}}
                @foreach ($prescripciones as $prescripcion)
                    @php $index++;@endphp
                    <tr>
                        <td width="20">{{ $index }}</td>
                        <td>{{ $prescripcion }}</td>
                    </tr>
                @endforeach


                {{-- MEDICAMENTOS --}}
                @foreach ($medicamentos as $item)
                    @if ($item->Item->TipoProducto=='0')
                        @php $index++;@endphp
                        <tr>
                            <td width="20">{{ $index }}</td>
                            <td>{{ $item->Indicacion }}</td>
                        </tr>
                    @endif
                @endforeach
            </table>
        </div>

        <br>
        <!-- INTERCONSULTAS SOLICITADAS/REALIZADAS -->
        <div>
            <div class="text-bold mb-1">INTERCONSULTAS SOLICITADAS/REALIZADAS</div>
            <table class="table table-border table-padding">
                <tr class="text-left text-bold">
                    <td>ESPECIALIDAD</td>
                    <td width="200">MOTIVO</td>
                </tr>
                @foreach ($interconsultas as $item)
                    <tr>
                        <td>{{ $item->EspecialidadSolicitada->Nombre }}</td>
                        <td>{{ $item->MotivoInterconsulta->Descripcion }}</td>
                    </tr>
                @endforeach
            </table>
        </div>

        <br>
        <!-- PROCEDIMIENTOS MÉDICOS - QUIRÚRGICOS QUE SE REALIZARÓN -->
        <div>
            <div class="text-bold mb-1">PROCEDIMIENTOS MÉDICOS - QUIRÚRGICOS QUE SE REALIZARÓN</div>
            <table class="table table-border table-padding">
                <tr class="text-center text-bold">
                    <td width="80">CÓDIGO</td>
                    <td class="text-left">DESCRIPCIÓN</td>
                    <td width="80">DX</td>
                </tr>

                @foreach ($procedimientos as $item)
                <tr>
                    <td>{{ $item->Producto->Codigo }}</td>
                    <td>{{ $item->Producto->Nombre }}</td>
                    <td>{{ $item->Diagnostico->codigo }}</td>
                </tr>
{{-- 
                @php
                    dd($item->toArray());
                @endphp --}}
                    
                @endforeach
            </table>
        </div>
        <br>

        <!-- DIAGNÓSTICOS DE EGRESO -->
        <div>
            <div class="text-bold mb-1">DIAGNÓSTICOS DE EGRESO</div>
            <table class="table table-border table-padding">
                <tr>
                    <td class="text-bold text-center" width="80">CIE-10</td>
                    <td class="text-bold">DESCRIPCIÓN</td>
                    <td class="text-bold text-center" width="35">D</td>
                    <td class="text-bold text-center" width="35">P</td>
                    <td class="text-bold text-center" width="35">R</td>
                </tr>

                @foreach ($diagnosticosEgreso as $item)
                    <tr class="text-center">
                        <td>{{ $item->Diagnostico->Codigo }}</td>
                        <td class="text-left">{{ $item->Diagnostico->Descripcion }}</td>
                        <td>
                            {{$item->SubClasificacionDx->Codigo=='D'? 'X': ''}}
                        </td>
                        <td>
                            {{$item->SubClasificacionDx->Codigo=='P'? 'X': ''}}
                        </td>
                        <td>
                            {{$item->SubClasificacionDx->Codigo=='R'? 'X': ''}}
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>

        <br>
        <!-- DIAGNÓSTICOS DE EGRESO -->
        <div>
            <span class="text-bold">DESTINO DE EGRESADO: </span> {{ $atencion->DestinoAtencion->Descripcion }}
            <br>
            <span class="text-bold">FECHA ALTA: </span> {{ $atencion->FechaEgreso? $atencion->FechaHoraEgreso->format('d/m/Y H:i') : '' }}
        </div>
        <br>

        <!-- RESPONSABLE -->
        <div class="text-center" style="margin-top: 80px;">
            <span>
                <span class="text-bold" style="border-top: 1px solid #000;">
                    {{ $evolucion->Medico->Empleado->ApellidosNombres }}
                </span>
                <br>
                <span>Médico Responsable</span>
            </span>
        </div>


</body>
</html>