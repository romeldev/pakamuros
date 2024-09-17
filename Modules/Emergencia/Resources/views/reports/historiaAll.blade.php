<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Historia de Emergencia</title>

    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    <style>
        .firma {
            min-width: 220px;
            /* background: red; */
            display: inline-block;
            border-top: 1px solid black;
            margin-top: 100px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    @php
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;
        $triaje = $atencion->triajeIngreso;
        $evolucion = $evoluciones[0];
        $sv = $evolucion->SignoVital;

        $ef = $evolucion->ExamenFisico;

        $diagnosticosIngreso = $evolucion->EvolucionDiagnosticos;

        $examenes = $evolucion->RecetasDetallesServ;

        $medicamentos = $evolucion->RecetasDetallesFarm;
        $prescripciones = $evolucion->PrescripcionItems;

        $interconsultas = $evolucion->Interconsultas;

        $diagnosticosEgreso = $atencion->AtencionDiagnosticosEgreso;

        $procedimientos = $evolucion->Procedimientos;
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>HISTORIA CLÍNICA DE EMERGENCIA</h2>
    </div>


    {{-- ADMISION Y PACIENTE --}}
    <table border="0" width="100%">
        <tr>
            <td width="50%">
                <table class="table table-condensed">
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
                <table class="table table-condensed">
                    <tr>
                        <td class="text-bold" width="100px;">N° Historia</td>
                        <td>
                            {{ $paciente->NumeroHistoria }}
                            <span style="padding-left: 20px">
                                <b>N° Archivo</b>
                                {{ $paciente->NumeroArchivo }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-bold" width="100px;">N° Archivo:</td>
                        <td>{{ $paciente->NumeroArchivo }}</td>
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
        <div>
            <b>Motivo de consulta:</b> {{ $evolucion->Motivo }}
        </div>
        <div>
            <b>Tiempo de efermedad:</b> {{ $evolucion->TiempoEnfermedad }}
        </div>
        <div>
            <b>Relato:</b> {{ $evolucion->Relato }}
        </div>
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
        <table class="table table-border">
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
                <td class="text-center">{{ $sv->Presion? $sv->Presion.' mmHg': '' }}</td>
                <td class="text-center">{{ $sv->Fc? $sv->Fc.' r.p.m': '' }}</td>
                <td class="text-center">{{ $sv->Fr? $sv->Fr.' l.p.m': '' }}</td>
                <td class="text-center">{{ $sv->Sato2? $sv->Sato2.' %': '' }}</td>
                <td class="text-center">{{ $sv->Temp? $sv->Temp.' °C': '' }}</td>
                <td class="text-center">{{ $sv->Peso? $sv->Peso.' kg': '' }}</td>
                <td class="text-center">{{ $sv->Talla? $sv->Talla.' cm': '' }}</td>
            </tr>
        </table>
    </div>

    <br>
    {{-- EXAMEN FÍSICO --}}
    <div>
        <div class="text-bold mb-1">EXAMEN FÍSICO</div>
        <ul class="list">
            @if ($ef['General'])
                <li><b>General</b>: {{ $ef['General'] }}</li>
            @endif
            @if ($ef['Respiratorio'])
                <li><b>Respiratorio</b>: {{ $ef['Respiratorio'] }}</li>
            @endif
            @if ($ef['Cardiovascular'])
                <li><b>Cardiovascular</b>: {{ $ef['Cardiovascular'] }}</li>
            @endif
            @if ($ef['Abdomen'])
                <li><b>Abdomen</b>: {{ $ef['Abdomen'] }}</li>
            @endif
            @if ($ef['Neurologico'])
                <li><b>Neurológico</b>: {{ $ef['Neurologico'] }}</li>
            @endif
            @if ($ef['Genitourinario'])
                <li><b>Genitourinario</b>: {{ $ef['Genitourinario'] }}</li>
            @endif
            @if ($ef['Locomotor'])
                <li><b>Locomotor</b>: {{ $ef['Locomotor'] }}</li>
            @endif
            @if ($ef['Otros'])
                <li><b>Otros</b>: {{ $ef['Otros'] }}</li>
            @endif
        </ul>
    </div>

    <br>
    <!-- DIAGNÓSTICOS DE INGRESO -->
    <div>
        <div class="text-bold mb-1">DIAGNÓSTICOS INGRESO</div>
        <ul class="list">
            @foreach ($diagnosticosIngreso as $item)
            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}</li>
            @endforeach
        </ul>
    </div>

    {{-- <div style="page-break-after: always;"></div> --}}
    <br>
    {{-- EXAMENES AUXILIARES --}}
    <div>
        <div class="text-bold mb-1">EXAMENES AUXILIARES</div>
        <ul class="list">
            @foreach ($examenes as $item)
            <li>{{ "{$item->Item->Codigo} - {$item->Item->Nombre} x{$item->CantidadPedida} ({$item->RecetaServ->PuntoCarga->Descripcion} )" }}</li>
            @endforeach
        </ul>
    </div>

    <br>
    {{-- TRATAMIENTO --}}
    <div>
        <div class="text-bold mb-1">TRATAMIENTO</div>
        {{-- Indicaciones --}}
        <div style="margin-left: 10px;">
            <div class="text-bold">Indicaciones:</div>
            <ul class="list">
                @foreach ($prescripciones as $item)
                <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
        {{-- Medicamentos --}}
        <div style="margin-left: 10px;">
            <div class="text-bold">Medicamentos:</div>
            <ul class="list">
                @foreach ($medicamentos as $item)
                    @if ($item->Item->TipoProducto=='0')
                        <li>{{ $item->Indicacion }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>

    <br>
    <!-- INTERCONSULTAS -->
    <div>
        <div class="text-bold mb-1">INTERCONSULTAS</div>
        <ul class="list">
            @foreach ($interconsultas as $item)
            <li>{{ "{$item->EspecialidadSolicitada->Nombre} - Motivo: {$item->MotivoInterconsulta->Descripcion}" }}</li>
            @endforeach
        </ul>
    </div>

    <br>
    <!-- PROCEDIMIENTOS MÉDICOS - QUIRÚRGICOS QUE SE REALIZARÓN -->
    <div>
        <div class="text-bold mb-1">PROCEDIMIENTOS MÉDICOS - QUIRÚRGICOS QUE SE REALIZARÓN</div>
        <ul class="list">
            @foreach ($procedimientos as $item)
            <li>{{ "{$item->Producto->Codigo} - {$item->Producto->Nombre} (DX: {$item->Diagnostico->codigo})" }}</li>
            @endforeach
        </ul>
    </div>
    <br>

    <!-- DIAGNÓSTICOS DE EGRESO -->
    <div>
        <div class="text-bold mb-1">DIAGNÓSTICOS DE EGRESO</div>
        <ul class="list">
            @foreach ($diagnosticosEgreso as $item)
            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}</li>
            @endforeach
        </ul>
    </div>

    <br>
    <!-- DESTINO -->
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

    <!-----------------------------------------------------  EVOLUCIONES---------------------------------------------------------->
    
    @foreach ($evoluciones->skip(1) as $evo)
        
    <div style="page-break-after: always;"></div>
    <div class="text-center">
        <h2>EVOLUCIÓN CLÍNICA</h2>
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
                        <td>{{ $evo->Servicio->Nombre }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Fecha:</td>
                        <td>{{ $evo->Fecha->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Cama:</td>
                        <td>{{ $evo->Estancia->Cama->Codigo?? '---' }}</td>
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
    {{-- SIGNOS VITALES --}}
    <div>
        <div class="text-bold mb-1">SIGNOS VITALES</div>
        @php
            $sv = $evo->SignoVital;
        @endphp
        <table class="table table-border">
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
                <td class="text-center">{{ $sv->Presion? $sv->Presion.' mmHg': '' }}</td>
                <td class="text-center">{{ $sv->Fc? $sv->Fc.' r.p.m': '' }}</td>
                <td class="text-center">{{ $sv->Fr? $sv->Fr.' l.p.m': '' }}</td>
                <td class="text-center">{{ $sv->Sato2? $sv->Sato2.' %': '' }}</td>
                <td class="text-center">{{ $sv->Temp? $sv->Temp.' °C': '' }}</td>
                <td class="text-center">{{ $sv->Peso? $sv->Peso.' kg': '' }}</td>
                <td class="text-center">{{ $sv->Talla? $sv->Talla.' cm': '' }}</td>
            </tr>
        </table>
    </div>

    <br>
    <!-- DIAGNÓSTICOS -->
    <div>
        <div class="text-bold mb-1">DIAGNÓSTICOS</div>
        <ul class="list">
            @foreach ($evo->EvolucionDiagnosticos as $item)
            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}</li>
            @endforeach
        </ul>
    </div>

    <br>
    {{-- 1. ANAMNESIS --}}
    <div>
        <div class="text-bold mb-1">1. ANAMNESIS</div>
        <div class="text-justify">Subjetivo: {{ $evo->Subjetivo }}</div>
    </div>

    <br>
    {{-- 2. EXAMEN FÍSICO --}}
    <div>
        <div class="text-bold mb-1">2. EXAMEN FÍSICO</div>
        @php
            $ef = $evo->ExamenFisico;
        @endphp
        <ul class="list">
            @if ($ef['General'])
                <li><b>General</b>: {{ $ef['General'] }}</li>
            @endif
            @if ($ef['Respiratorio'])
                <li><b>Respiratorio</b>: {{ $ef['Respiratorio'] }}</li>
            @endif
            @if ($ef['Cardiovascular'])
                <li><b>Cardiovascular</b>: {{ $ef['Cardiovascular'] }}</li>
            @endif
            @if ($ef['Abdomen'])
                <li><b>Abdomen</b>: {{ $ef['Abdomen'] }}</li>
            @endif
            @if ($ef['Neurologico'])
                <li><b>Neurológico</b>: {{ $ef['Neurologico'] }}</li>
            @endif
            @if ($ef['Genitourinario'])
                <li><b>Genitourinario</b>: {{ $ef['Genitourinario'] }}</li>
            @endif
            @if ($ef['Locomotor'])
                <li><b>Locomotor</b>: {{ $ef['Locomotor'] }}</li>
            @endif
            @if ($ef['Otros'])
                <li><b>Otros</b>: {{ $ef['Otros'] }}</li>
            @endif
        </ul>
    </div>

    <br>
    {{-- 3. ANAMNESIS --}}
    <div>
        <div class="text-bold mb-1">3. APRECIACIÓN</div>
        <div class="text-justify">{{ $evo->Apreciacion }}</div>
    </div>

    <br>
    {{-- 4. PLAN --}}
    <div>
        <div class="text-bold mb-1">4. PLAN</div>
        {{-- Indicaciones --}}
        <div>
            <div class="text-bold">Indicaciones:</div>
            <ul class="list">
                @foreach ($evo->PrescripcionItems as $item)
                <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
        {{-- Medicamentos --}}
        <div>
            <div class="text-bold">Medicamentos:</div>
            <ul class="list">
                @foreach ($evo->RecetasDetallesFarm as $item)
                    @if ($item->Item->TipoProducto=='0')
                        <li>{{ $item->Indicacion }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
        {{-- Examenes auxiliares --}}
        <div>
            <div class="text-bold">Examenes auxiliares:</div>
            <ul class="list">
                @foreach ($evo->RecetasDetallesServ as $item)
                <li>{{ "{$item->Item->Codigo} - {$item->Item->Nombre} x{$item->CantidadPedida} ({$item->RecetaServ->PuntoCarga->Descripcion} )" }}</li>
                @endforeach
            </ul>
        </div>
        {{-- Interconsultas --}}
        <div>
            <div class="text-bold">Interconsultas:</div>
            <ul class="list">
                @foreach ($evo->Interconsultas as $item)
                <li>{{ "{$item->EspecialidadSolicitada->Nombre} - Motivo: {$item->MotivoInterconsulta->Descripcion}" }}</li>
                @endforeach
            </ul>
        </div>
        {{-- Procedimientos --}}
        <div>
            <div class="text-bold">Procedimientos:</div>
            <ul class="list">
                @foreach ($evo->Procedimientos as $item)
                <li>{{ "{$item->Producto->Codigo} - {$item->Producto->Nombre} (DX: {$item->Diagnostico->codigo})" }}</li>
                @endforeach
            </ul>
        </div>

    </div>

    <!-- RESPONSABLE -->
    <div class="text-center" style="margin-top: 80px;">
        <span>
            <span class="text-bold" style="border-top: 1px solid #000;">
                {{ $evo->Medico->Empleado->ApellidosNombres }}
            </span>
            <br>
            <span>Médico Responsable</span>
        </span>
    </div>
    
    @endforeach

    <!--  -------------------------------------------------PAPELETA-------------------------------------------------- -->
    
    @if ($atencion->IdTipoAlta)
        <div style="page-break-after: always;"></div>
        <div class="text-center">
            <h2>PAPELETA DE ALTA</h2>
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
                            <td class="text-bold">F.Ingreso:</td>
                            <td>{{ $atencion->FechaHoraIngreso->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">Servicio:</td>
                            <td>{{ $atencion->ServicioEgreso->Nombre }}</td>
                            @if ($atencion->IdCamaEgreso)
                                <span style="margin-left: 50px;">
                                    <b>Cama: </b>{{ $atencion->CamaEgreso->Codigo }}
                                </span>
                            @endif
                        </tr>
                        <tr>
                            <td class="text-bold">F.Alta:</td>
                            <td>{{ $atencion->FechaHoraEgreso? $atencion->FechaHoraEgreso->format('d/m/Y H:i'): '' }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">Estancia:</td>
                            <td>{{ $atencion->calTiempoEstancia() }} Horas</td>
                        </tr>
                        <tr>
                            <td class="text-bold">Financ.:</td>
                            <td>{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">Destino:</td>
                            <td>{{ $atencion->DestinoAtencion->Descripcion }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">Tipo:</td>
                            <td>{{ $atencion->TipoAlta->Descripcion }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">Condición:</td>
                            <td>{{ $atencion->CondicionAlta->Descripcion }}</td>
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
                            <td>{{ $paciente->NumeroHistoria }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold" width="100px;">N° Archivo:</td>
                            <td>{{ $paciente->NumeroArchivo }}</td>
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
                            <td class="text-bold">Afiliación:</td>
                            <td>{{ $filiacion->CodigoAsegurado }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">
                                @if ($atencion->AtencionAlta->NroActaDef)
                                    N° acta de defuncion:
                                @endif
                            </td>
                            <td>{{ $atencion->AtencionAlta->NroActaDef }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        
        <br>
        <!-- DIAGNÓSTICOS DE EGRESO -->
        <div>
            <div class="text-bold mb-1">DIAGNÓSTICOS DE EGRESO</div>
            <ul class="list">
                @foreach ($diagnosticosEgreso as $item)
                <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}</li>
                @endforeach
            </ul>
        </div>

        {{-- FIRMAS --}}
        <table border="0" width="100%">
            <tr>
                <td class="text-center">
                    <span class="firma">Firma y Sello del Médico</span>
                </td>
                <td class="text-center">
                    <span class="firma">Firma y Sello de Banco de Sangre</span>
                </td>
            </tr>
            <tr>
                <td class="text-center">
                    <span class="firma">Firma y Sello de Farmacia</span>
                </td>
                <td class="text-center">
                    <span class="firma">Firma y Sello de Laboratorio</span>
                </td>
            </tr>
            <tr>
                <td class="text-center">
                    <span class="firma">Firma y Sello de Imagenología</span>
                </td>
                <td class="text-center">
                    <span class="firma">Firma y/o Sello de Otros 1</span>
                </td>
            </tr>
        </table>
        
    @endif
    
</body>
</html>