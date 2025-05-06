<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Enfermedad</title>

    {{-- importar hce.css --}}
    {{--  <link rel="stylesheet" href="{{ asset('css/oficio.css') }}"> --}}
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

        $sv = $evolucion->SignoVital;

        $ef = $evolucion->ExamenFisico;

        $diagnosticos = $evolucion->EvolucionDiagnosticos;

        $examenes = $evolucion->RecetasDetallesServ;

        //$evoluciones = $atencion->Evoluciones;

        $evolucionCero = $atencion->EvolucionCero;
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

    <!-- Enfermedad actual -->
    <div>
        <div class="text-bold mb-1">1. ENFERMEDAD ACTUAL</div>
        <div class="text-justify ml">
            @if ($evolucionCero->Motivo)
                <div> <em><strong> Motivo:</strong> </em> {{ $evolucionCero->Motivo}}</div>
            @endif
            @if ($evolucionCero->TiempoEnfermedad)
                <div> <em><strong>Tiempo de enfermedad:</strong> </em>{{ $evolucionCero->TiempoEnfermedad }}</div>
            @endif

            <div>{{ $evolucionCero->Relato }}</div>
        </div>
    </div>
    <br>
    <!-- Antecedentes -->
    <div>
        <div class="text-bold mb-1">2. ANTECEDENTES PERSONALES Y FAMILIARES</div>
        <div class="text-justify ml">
            {{ $evolucionCero->Antecedentes }}
        </div>
    </div>

    <br>
    {{-- 2. EXAMEN FÍSICO --}}
    <div>
        <div class="text-bold mb-1">3. EXAMEN FÍSICO</div>
        <ul class="list ml">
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
    <!-- examen fisico -->
    <!--div>
        <div class="text-bold mb-1">EXAMEN CLÍNICO</div>
        <table border="0" width="100%">
            <tr>
                <td>
                    <ul class="list">
                        <li>General : {{ $evolucion->EFGeneral }}</li>
                        <li>Cardio Vascular : {{ $evolucion->EFCardiovascular }}</li>
                        <li>Neurológico : {{ $evolucion->EFNeurologico }}</li>
                        <li>Locomotor : {{ $evolucion->EFLocomotor }}</li>
                    </ul>
                </td>
                <td>
                    <ul class="list">
                        <li>Respiratorio : {{ $evolucion->EFRespiratorio }}</li>
                        <li>Abdomen : {{ $evolucion->EFAbdomen }}</li>
                        <li>Genitourinario : {{ $evolucion->EFGenitourinario }}</li>
                        <li>Otros : {{ $evolucion->Otros }}</li>
                    </ul>
                </td>

            </tr>
        </table>
    </div-->

     <!-- EXAMENES AUXILIARES -->
    <div>
        <div class="text-bold mb-1">4. EXÁMENES AUXILIARES</div>
        <ul class="list ml">
            @foreach ($examenes as $examen)
                <li>{{ "{$examen->Diagnostico->Codigo} - {$examen->Item->Nombre}" }}</li>
            @endforeach
        </ul>
    </div>
    <br>

    <!-- DIAGNÓSTICOS -->
    <div>
        <div class="text-bold mb-1">5. DIAGNÓSTICOS</div>
        <ul class="list ml">
            @foreach ($diagnosticos as $item)
            <li>{{ "{$item->Diagnostico->Codigo} - {$item->Diagnostico->Descripcion} ({$item->SubClasificacionDx->Descripcion})" }}</li>
            @endforeach
        </ul>
    </div>
    <br>
</body>
</html>
