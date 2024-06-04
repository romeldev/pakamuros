<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Historia - CE</title>

    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
</head>
<body>
    @php
        $paciente = $atencion->Paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        $atencionCe = $atencion->AtencionCe;

        $pacienteAd = $atencion->paciente->DatosAdicionales;

        $citaMotivo = $atencionCe->CitaMotivoJson;
        $examenFisico = $atencionCe->CitaExamenClinicoJson;

        // dd($examenFisico);


        // dd($pacienteAd->toArray());
        

    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>HISTORIA - CONSULTA EXTERNA</h2>
    </div>

    <br>
    {{-- I. DATOS GENERALES: SERVICIO Y PACIENTE --}}
    <div>
        <div class="text-bold mb-1">I. DATOS GENERALES</div>
        <div style="margin-left: 10px">
            <table border="0" width="100%">
                <tr>
                    <td width="50%">
                        <table class="table table-condensed table-border">
                            <tr>
                                <td class="text-bold" width="80px;">Cuenta</td>
                                <td colspan="3">{{ $atencion->IdCuenta }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Servicio:</td>
                                <td colspan="3">{{ $atencion->ServicioIngreso->Nombre }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Fecha:</td>
                                <td>{{ $atencion->FechaIngreso->format('d/m/Y') }}</td>
                                <td class="text-bold">Hora:</td>
                                <td>{{ $atencion->FechaHoraIngreso->format('H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Financ.</td>
                                <td>{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
                                <td class="text-bold">Filiación:</td>
                                <td>{{ $filiacion->CodigoAsegurado }}</td>
                            </tr>
                        </table>
                    </td>
                    <td width="50%">
                        <table class="table table-condensed table-border">
                            <tr>
                                <td class="text-bold" width="100px;">Paciente:</td>
                                <td colspan="3">{{ $paciente->ApellidosNombres }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold" width="100px;">N° Historia:</td>
                                <td>{{ $paciente->NumeroHistoria }}</td>
                                <td class="text-bold">N° Archivo:</td>
                                <td>{{ $paciente->NumeroArchivo }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Sexo:</td>
                                <td>{{ $paciente->Sexo->Descripcion }}</td>
                                <td class="text-bold">Edad:</td>
                                <td>{{ $paciente->EdadText }}</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Peso:</td>
                                <td>2</td>
                                <td class="text-bold">Talla:</td>
                                <td>4</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <br>
    {{-- II. ANAMNESIS --}}
    <div>
        <div class="text-bold mb-1">II. ANAMNESISS</div>
        <div style="margin-left: 10px">
            <div class="text-bold">ENFERMEDAD ACTUAL</div>
            <div style="margin-left: 10px">
                <div>
                    <span class="text-bold">Tiempo de enfermedad:</span> {!!  nl2br($citaMotivo->MotivoConsulta?? '')  !!}
                </div>
                <div>
                    <span class="text-bold">Motivo de consulta:</span> {!! nl2br($citaMotivo->MotivoConsulta?? '') !!}
                </div>
                <div>
                    <span class="text-bold">Sintomas y signos principales: <br> </span> {!! nl2br($citaMotivo->Relato?? '') !!}
                </div>
            </div>
            <div class="text-bold">ANTECEDENTES</div>
            <div style="margin-left: 10px">
                <div>
                    <span class="text-bold">Quirúrgicos:</span> {!! $pacienteAd->antecedQuirurgico ?? '' !!}
                </div>
                <div>
                    <span class="text-bold">Patológicos:</span> {!! $pacienteAd->antecedPatologico ?? '' !!}
                </div>
                <div>
                    <span class="text-bold">Alérgicos:</span> {!! $pacienteAd->antecedAlergico ?? '' !!}
                </div>
                <div>
                    <span class="text-bold">Obstétrico:</span> {!! $pacienteAd->antecedObstetrico ?? '' !!}
                </div>
                <div>
                    <span class="text-bold">Familiares:</span> {!! $pacienteAd->antecedFamiliar ?? '' !!}
                </div>
                <div>
                    <span class="text-bold">Otros:</span> {!! $pacienteAd->antecedentes ?? '' !!}
                </div>
            </div>
        </div>
    </div>

    <br>
    {{-- III. EXÁMEN FISICO --}}
    <div>
        <div class="text-bold mb-1">III. EXÁMEN FISICO</div>
        <div style="margin-left: 10px">
            <div>
                <span class="text-bold">Funciones vitales:</span> {{ $atencionCe->SignosVitalesDescripcion }}
            </div>
            <div>
                <span class="text-bold">Examen general:</span> <br> {!! nl2br($examenFisico->General?? '') !!}
            </div>
            <div>
                <span class="text-bold">Examen regional: </span> <br>
                @if (trim($examenFisico->Respiratorio?? '')!=='')
                    <div>Respiratorio: {{ $examenFisico->Respiratorio }}</div>
                @endif
                @if (trim($examenFisico->Cardiovascular?? '')!=='')
                    <div>Cardiovascular: {{ $examenFisico->Cardiovascular }}</div>
                @endif
                @if (trim($examenFisico->Abdomen?? '')!=='')
                    <div>Abdomen: {{ $examenFisico->Abdomen }}</div>
                @endif
                @if (trim($examenFisico->Neurologico?? '')!=='')
                    <div>Neurologico: {{ $examenFisico->Neurologico }}</div>
                @endif
                @if (trim($examenFisico->Genitourinario?? '')!=='')
                    <div>Genitourinario: {{ $examenFisico->Genitourinario }}</div>
                @endif
                @if (trim($examenFisico->Locomotor?? '')!=='')
                    <div>Locomotor: {{ $examenFisico->Locomotor }}</div>
                @endif
                @if (trim($examenFisico->Otros?? '')!=='')
                    <div>Otros: {{ $examenFisico->Otros }}</div>
                @endif
            </div>
        </div>
    </div>

    <br>
    <!-- DIAGNÓSTICOS -->
    {{-- <div>
        <div class="text-bold mb-1">DIAGNÓSTICOS</div>
        <ul class="list">
            @foreach ($diagnosticos as $item)
            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}</li>
            @endforeach
        </ul>
    </div> --}}

    <br>
    {{-- 1. ANAMNESIS --}}
    {{-- <div>
        <div class="text-bold mb-1">1. ANAMNESIS</div>
        <div class="text-justify">Subjetivo: {{ $evolucion->Subjetivo }}</div>
    </div> --}}

    <br>
    {{-- 2. EXAMEN FÍSICO --}}
    {{-- <div>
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
    </div> --}}

    <br>
    {{-- 3. ANAMNESIS --}}
    {{-- <div>
        <div class="text-bold mb-1">3. APRECIACIÓN</div>
        <div class="text-justify">{{ $evolucion->Apreciacion }}</div>
    </div> --}}

    <br>
    {{-- 4. PLAN --}}
    <div>
        <div class="text-bold mb-1">4. PLAN</div>
        {{-- Indicaciones --}}
        {{-- <div>
            <div class="text-bold">Indicaciones:</div>
            <ul class="list">
                @foreach ($prescripciones as $item)
                <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div> --}}
        {{-- Medicamentos --}}
        {{-- <div>
            <div class="text-bold">Medicamentos:</div>
            <ul class="list">
                @foreach ($medicamentos as $item)
                    @if ($item->Item->TipoProducto=='0')
                        <li>{{ $item->Indicacion }}</li>
                    @endif
                @endforeach
            </ul>
        </div> --}}
        {{-- Examenes auxiliares --}}
        {{-- <div>
            <div class="text-bold">Examenes auxiliares:</div>
            <ul class="list">
                @foreach ($examenes as $item)
                <li>{{ "{$item->Item->Codigo} - {$item->Item->Nombre} x{$item->CantidadPedida} ({$item->RecetaServ->PuntoCarga->Descripcion} )" }}</li>
                @endforeach
            </ul>
        </div> --}}
        {{-- Interconsultas --}}
        {{-- <div>
            <div class="text-bold">Interconsultas:</div>
            <ul class="list">
                @foreach ($interconsultas as $item)
                <li>{{ "{$item->EspecialidadSolicitada->Nombre} - Motivo: {$item->MotivoInterconsulta->Descripcion}" }}</li>
                @endforeach
            </ul>
        </div> --}}
        {{-- Procedimientos --}}
        {{-- <div>
            <div class="text-bold">Procedimientos:</div>
            <ul class="list">
                @foreach ($procedimientos as $item)
                <li>{{ "{$item->Producto->Codigo} - {$item->Producto->Nombre} (DX: {$item->Diagnostico->codigo})" }}</li>
                @endforeach
            </ul>
        </div> --}}

    </div>
</body>
</html>