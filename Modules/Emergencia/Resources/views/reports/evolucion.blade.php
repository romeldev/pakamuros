<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Evolucion</title>

    {{-- importar hce.css --}}
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}
</head>
<body>
    @php
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $paciente = $atencion->paciente;
        $triaje = $atencion->triajeIngreso;

        $sv = $evolucion->SignoVital;

        $historia = $atencion->historiaEmergencia;

        $ef = $evolucion->ExamenFisico;

        $diagnosticos = $evolucion->EvolucionDiagnosticos;

        $examenes = $evolucion->RecetasDetallesServ;

        $medicamentos = $evolucion->RecetasDetallesFarm;

        $prescripciones = $evolucion->PrescripcionItems;

        $interconsultas = $evolucion->Interconsultas;

        $procedimientos = $evolucion->Procedimientos;

        $evolucionFunciones = $evolucion->FuncionesBiologicas;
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
                        <td>{{ $evolucion->Servicio->Nombre }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Fecha:</td>
                        <td>{{ $evolucion->Fecha->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">Cama:</td>
                        <td>{{ $evolucion->Estancia->Cama->Codigo?? '---' }}</td>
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
                        <td>{{ $paciente->EdadYmdText }}</td>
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
    {{-- FUNCIONES BIOLOGICAS --}}
    <div>
        <div class="text-bold mb-1">FUNCIONES BIOLÓGICAS</div>
        <table class="table table-border">
            <tr>
                @foreach ($funcionesBiologicas as $item)
                    <td class="text-center text-bold">{{ $item->Descripcion}}</td>
                @endforeach
            </tr>
            <tr>
                @foreach ($funcionesBiologicas as $item)
                @php
                    $funciones = isset($evolucionFunciones[$item->Id]) ? $evolucionFunciones[$item->Id] : []
                @endphp
                    <td class="text-center">
                        @foreach ($funciones as $fn)
                            <span>{{ $fn->Categoria}}{{ $fn->Categoria ? ':' : '' }}{{ $fn->Resultado}}</span><br>
                        @endforeach
                    </td>
                @endforeach
            </tr>
        </table>
    </div>

    <br>
    <!-- DIAGNÓSTICOS -->
    <div>
        <div class="text-bold mb-1">DIAGNÓSTICOS</div>
        <ul class="list">
            @foreach ($diagnosticos as $item)
            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}</li>
            @endforeach
        </ul>
    </div>

    <br>
    {{-- 1. ANAMNESIS --}}
    <div>
        <div class="text-bold mb-1">1. ANAMNESIS</div>
        <div class="text-justify">Subjetivo: {{ $evolucion->Subjetivo }}</div>
    </div>

    <br>
    {{-- 2. EXAMEN FÍSICO --}}
    <div>
        <div class="text-bold mb-1">2. EXAMEN FÍSICO</div>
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
        <div class="text-justify">{{ $evolucion->Apreciacion }}</div>
        <div class="text-justify"><b>Evolucion:</b> {{ $evolucion->EstadoEvolucion}}</div>
        <div class="text-justify"><b>Pronóstico:</b> {{ $evolucion->Pronostico}}</div>
    </div>

    <br>
    {{-- 4. PLAN --}}
    <div>
        <div class="text-bold mb-1">4. PLAN</div>
        {{-- Indicaciones --}}
        <div>
            <div class="text-bold">Indicaciones:</div>
            <ul class="list">
                @foreach ($prescripciones as $item)
                <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
        {{-- Medicamentos --}}
        {{--
        <div>
            <div class="text-bold">Medicamentos:</div>
            <ul class="list">
                @foreach ($medicamentos as $item)
                    @if ($item->Item->TipoProducto=='0')
                        <li>{{ $item->Indicacion }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
        --}}
        {{-- Examenes auxiliares --}}
        <div>
            <div class="text-bold">Examenes auxiliares:</div>
            <ul class="list">
                @foreach ($examenes as $item)
                <li>{{ "{$item->Item->Codigo} - {$item->Item->Nombre} x{$item->CantidadPedida} ({$item->RecetaServ->PuntoCarga->Descripcion} )" }}</li>
                @endforeach
            </ul>
        </div>
        {{-- Interconsultas --}}
        <div>
            <div class="text-bold">Interconsultas:</div>
            <ul class="list">
                @foreach ($interconsultas as $item)
                <li>{{ "{$item->EspecialidadSolicitada->Nombre} - Motivo: {$item->MotivoInterconsulta->Descripcion}" }}</li>
                @endforeach
            </ul>
        </div>
        {{-- Procedimientos --}}
        <div>
            <div class="text-bold">Procedimientos:</div>
            <ul class="list">
                @foreach ($procedimientos as $item)
                <li>{{ "{$item->Producto->Codigo} - {$item->Producto->Nombre} (DX: {$item->Diagnostico->codigo})" }}</li>
                @endforeach
            </ul>
        </div>

    </div>

    <!-- DESTINO -->
    @if ($esUltimaEvolucion && $atencion->FechaEgreso)
    <br>
    <div>
        <span class="text-bold">DESTINO DE EGRESADO: </span> {{ $atencion->DestinoAtencion->Descripcion }}
        <br>
        <span class="text-bold">FECHA ALTA: </span> {{ $atencion->FechaEgreso? $atencion->FechaHoraEgreso->format('d/m/Y H:i') : '' }}
    </div>
    @endif

    <br>
    {{-- <div class="page-break"></div> --}}
    <!-- RESPONSABLE -->
    {{-- <div class="text-center" style="margin-top: 80px;">
        <span>
            <span class="text-bold" style="border-top: 1px solid #000;">
                {{ $evolucion->Medico->Empleado->ApellidosNombres }}
            </span>
            <br>
            <span>Médico Responsable</span>
        </span>
    </div> --}}
</body>
</html>
