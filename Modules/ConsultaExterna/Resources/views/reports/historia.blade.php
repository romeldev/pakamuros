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
        {{-- <h2>HISTORIA - CONSULTA EXTERNA</h2> --}}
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
    <!-- IV. DIAGNÓSTICOS -->
    <div>
        <div class="text-bold mb-1">IV. DIAGNÓSTICOS</div>
        <div style="margin-left: 10px">
            <table class="table table-condensed">
                @for($i=0; $i < $atencion->Diagnosticos->count(); $i+=2)
    
                    @php
                        $dx1 = $atencion->Diagnosticos->get($i);
                        $dx2 = $atencion->Diagnosticos->get($i+1);
                    @endphp
                    <tr>
                        <td width="50%">{{ $dx1->Diagnostico->Codigo.' - '.$dx1->Diagnostico->Descripcion.' ('.$dx1->SubClasificacionDx->Descripcion.')' }}</td>
                        <td >{{ $dx2? $dx2->Diagnostico->Codigo.' - '.$dx1->Diagnostico->Descripcion.' ('.$dx1->SubClasificacionDx->Descripcion.')': '' }}</td>
                    </tr>
                @endfor
            </table>
        </div>
    </div>

    <br>
    <!-- V. PLAN DE TRABAJO -->
    <div>
        <div class="text-bold mb-1">V. PLAN DE TRABAJO</div>
        <div style="margin-left: 10px">

            @if ($atencion->DestinoAtencion->Codigo=='R')
                <div>
                    <span class="text-bold">Referencia:</span> {{ $atencion->DatosAdicionales->establecimientoDestino->Codigo.' - '.$atencion->DatosAdicionales->establecimientoDestino->Nombre }}
                </div>
            @endif
            @if ($atencion->DestinoAtencion->Codigo=='C')
                <div>
                    <span class="text-bold">Contrareferencia:</span> {{ $atencion->DatosAdicionales->establecimientoDestino->Codigo.' - '.$atencion->DatosAdicionales->establecimientoDestino->Nombre }}
                </div>
            @endif


            <div>
                <span class="text-bold">Observación:</span> {!! nl2br($atencionCe->CitaObservaciones?? '')  !!}
            </div>
        </div>
    </div>
    </div>
</body>
</html>