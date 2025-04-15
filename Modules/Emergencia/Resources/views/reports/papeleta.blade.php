<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Papeleta</title>

    {{-- importar hce.css --}}
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}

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
        $paciente = $atencion->paciente;
        $filiacion = $atencion->DatosAdicionales->SisFiliacion;

        $diagnosticosEgreso = $atencion->AtencionDiagnosticosEgreso;

        $esHospi = $atencion->IdTipoServicio == App\SIGH\Models\Maestra\TipoServicio::HOSPITALIZACION;

        $atencionEmergencia = null;
        if ($esHospi) {
            $atencionEmergencia = $atencion->EmerHosp->AtencionE ?? null;
        }
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h2>PAPELETA DE ALTA</h2>
    </div>

    {{-- <br> --}}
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
                        <td>{{ $atencionEmergencia ? $atencionEmergencia->FechaHoraIngreso->format('d/m/Y H:i') :  $atencion->FechaHoraIngreso->format('d/m/Y H:i') }}</td>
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
</body>
</html>
