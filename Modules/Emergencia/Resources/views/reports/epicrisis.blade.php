<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Epicrisis</title>

    {{-- importar hce.css --}}
    {{-- {{ !! cssInLine('css/oficio.css') !! }} --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/oficio.css') }}"> --}}
    {!! cssInLine('css/oficio.css') !!}
</head>
<body>
    @php
        $paciente = $atencion->paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;

        $diagnosticosIngreso = $atencion->AtencionDiagnosticosIngreso;
        $diagnosticosEgreso = $atencion->AtencionDiagnosticosEgreso;

    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>EPICRISIS</h2>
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
                    @if ($atencion->IdCamaEgreso)
                        <tr>
                            <td class="text-bold">Cama:</td>
                            <td>{{ $atencion->CamaEgreso->Codigo  }}</td>
                        </tr>
                    @endif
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
                </table>
            </td>
        </tr>
    </table>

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

    <br>
    <!-- RESUMEN ENFERMEDAD ACTUAL -->
    <div>
        <div class="text-bold">RESUMEN ENFERMEDAD ACTUAL:</div>
        <div class="text-justify">
            {{-- {{ $atencion->DatosAdicionalesAlta->EnfermedadActual }} --}}
            {!! nl2br(e($atencion->DatosAdicionalesAlta->EnfermedadActual)) !!}
        </div>
    </div>

    <br>
    <!-- RECOMENDACIONES Y TRATAMIENTO -->
    <div>
        <div class="text-bold">RECOMENDACIONES Y TRATAMIENTO:</div>
        <div class="text-justify">
            {{-- {{ $atencion->DatosAdicionalesAlta->RecomendacionesyTratamiento }} --}}
            {!! nl2br(e($atencion->DatosAdicionalesAlta->RecomendacionesyTratamiento)) !!}
        </div>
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
    <!-- PRONÓSTICO Y EVOLUCIÓN -->
    <div>
        <div class="text-bold">PRONÓSTICO Y EVOLUCIÓN:</div>
        <div class="text-justify">
            {{-- {{ $atencion->DatosAdicionalesAlta->Pronostico }} --}}
            {!! nl2br(e($atencion->DatosAdicionalesAlta->Pronostico)) !!}
        </div>
    </div>

    <br>
    <!-- DESTINO -->
    <div>
        <span class="text-bold">DESTINO DE EGRESADO: </span> {{ $atencion->DestinoAtencion->Descripcion }}
        <br>
        <br>
        <span class="text-bold">FECHA ALTA: </span> {{ $atencion->FechaEgreso? $atencion->FechaHoraEgreso->format('d/m/Y H:i') : '' }}
    </div>
</body>
</html>
