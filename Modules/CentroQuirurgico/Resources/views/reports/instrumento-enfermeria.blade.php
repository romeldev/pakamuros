<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style scoped>
        @page {
            margin: 60px 50px 130px 50px;
        }
        .container-firmas {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
            gap: 40px;
        }
        .d-firma {
            flex: 1;
            text-align: center;
        }
        tr {
            page-break-inside: avoid;
        }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>REPORTE INSTRUMENTOS DE ENFERMERIA</title>
    {!! cssInline('/css/anestesiologo.css') !!}
</head>
@php
    $programacion = $reporteInstrumentoEnfermeria->Programacion;
    $atencion = $programacion->Atencion;
    $paciente = $atencion->Paciente;
    $filiacion = $atencion->DatosAdicionales->SisFiliacion;
    $estancia = $atencion->ServicioEgreso;
    $estanciaA = $atencion->EstanciaActual;
    $contenido = $reporteInstrumentoEnfermeria->Detalle ?? [];
    $reportemedicamentos = $reporteInstrumentoEnfermeria->DetalleMedic ?? [];
    $reporteequiporopa = $reporteInstrumentoEnfermeria->detalleSetRopa ?? [];
    $reporteequipobiomedico = $reporteInstrumentoEnfermeria->detalleBiomedico ?? [];
@endphp
<body>
    <table style="font-size: .9rem">
        <tr>
            <td style="height: 10px; font-size: 1.6rem; padding-bottom: 10px;" class="bn" colspan="12">
                <strong> REPORTE INSTRUMENTOS DE ENFERMERÍA </strong>
            </td>
        </tr>
    </table>
    <table style="font-size: .7rem">
        <thead>
            <tr>
                <td class="bn" width="15px"></td>
                <td class="bn" width="32px"></td>
                <td class="bn" width="90px"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn" width="40px"></td>
                <td class="bn" width="70px"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
            </tr>
        </thead>
        <!-- PACIENTE -->
        <tr style="background-color: #f0f0f0;">
            <td class="cell" colspan="6" style="padding: 5px; text-align: center;"><strong>APELLIDO PATERNO</strong></strong></td>
            <td class="cell" colspan="8" style="padding: 5px; text-align: center;"><strong>APELLIDO MATERNO</strong></td>
            <td class="cell" colspan="6" style="padding: 5px; text-align: center;"><strong>NOMBRE</strong></td>
            <td class="cell" colspan="3" style="padding: 5px; text-align: center;"><strong>EDAD</strong></td>
            <td class="cell" colspan="3" style="padding: 5px; text-align: center;"><strong>SEXO</strong></td>
            <td class="cell" colspan="4" style="padding: 5px; text-align: center;"><strong>HC</strong></td>
        </tr>
        <tr>
            <td class="cell" colspan="6">{{ $atencion->Paciente->ApellidoPaterno }}</td>
            <td class="cell" colspan="8">{{ $atencion->Paciente->ApellidoMaterno }}</td>
            <td class="cell" colspan="6">{{ $atencion->Paciente->Nombres }}</td>
            {{-- <td class="cell" colspan="3">{{ $edad }}</td> --}}
            <td class="cell" colspan="3">{{ $atencion->EdadText }}</td>
            <td class="cell" colspan="3">{{ $paciente->Sexo->Descripcion }}</td>
            <td class="cell" colspan="4">{{ $paciente->NumeroHistoria }}</td>
        </tr>
        <!-- break -->
        <!-- UPS -->
        <tr style="background-color: #f0f0f0;">
            {{-- <td class="cell" colspan="6">UPS</td>
            <td class="cell" colspan="3">PISO</td> --}}
            <td class="cell" colspan="12" style="padding: 5px; text-align: center;"><strong>SERVICIO</strong></td>
            {{-- <td class="cell" colspan="3">CAMA</strong></td> --}}
            <td class="cell" colspan="12" style="padding: 5px; text-align: center;"><strong>TIPO DE SEGURO</strong></td>
            <td class="cell" colspan="6" style="padding: 5px; text-align: center;"><strong>N° DE SEGURO</strong></td>
        </tr>
        <tr>
            {{-- <td class="cell" colspan="6">{{ $estanciaA->Servicio->Especialidad->Ups->Denominacion ?? '' }}</td>
            <td class="cell" colspan="3"></td> --}}
            <td class="cell" colspan="12">{{ $estancia->Nombre ?? '' }}</td>
            {{-- <td class="cell" colspan="3"></td> --}}
            <td class="cell" colspan="12">{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
            <td class="cell" colspan="6">{{ $filiacion->CodigoAsegurado }}</td>
        </tr>
    </table>
    @isset($contenido)
        <table style="font-size: .7rem; width: 100%; border-collapse: collapse; margin-top: 15px;" border="1">
            <tr style="background-color: #f0f0f0;">
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">TIPO INSTRUMENTO</th>
                <th colspan="12" class="cell" style="padding: 5px; text-align: center;">NOMBRE</th>
            </tr>
            @php $primerItem = $contenido[0] ?? null; @endphp
            <tr>
                <td colspan="6" class="cell" style="padding: 5px;">Material Quirúrgicos</td>
                <td colspan="12" class="cell" style="text-align: center;">{{ $primerItem->Nombre ?? '—' }}</td>
            </tr>
            <tr style="background-color: #f0f0f0;">
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">CONTENIDO</th>
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">CANTIDAD</th>
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">OBSERVACIONES</th>
            </tr>
            @forelse ($contenido as $item)
                <tr>
                    <td colspan="6" class="cell" style="padding: 5px;">{{ $item->Contenido }}</td>
                    <td colspan="6" class="cell" style="text-align: center;">{{ $item->Cantidad }}</td>
                    <td colspan="6" class="cell" style="padding: 5px;">{{ $item->Observaciones }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="18" class="cell" style="padding: 5px; text-align: center;">No se registraron materiales quirúrgicos.</td>
                </tr>
            @endforelse
        </table>
    @endisset
    @isset($reportemedicamentos)
        <table style="font-size: .7rem; width: 100%; border-collapse: collapse; margin-top: 15px;" border="1">
            <tr style="background-color: #f0f0f0;">
                <th colspan="18" class="cell" style="padding: 5px; text-align: center;">TIPO INSTRUMENTO</th>
            </tr>
            <tr>
                <td colspan="18" class="cell" style="padding: 5px; text-align: center;">Medicamentos</td>
            </tr>
            <tr style="background-color: #f0f0f0;">
                <th colspan="3" class="cell" style="padding: 5px; text-align: center;">ID RECETA</th>
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">CONTENIDO</th>
                <th colspan="3" class="cell" style="padding: 5px; text-align: center;">CANTIDAD USADA</th>
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">OBSERVACIONES</th>
            </tr>
            @forelse ($reportemedicamentos as $item)
                <tr>
                    <td colspan="3" class="cell" style="padding: 5px;">{{ $item->IdReceta }}</td>
                    <td colspan="6" class="cell" style="text-align: center;">{{ $item->Contenido }}</td>
                    <td colspan="3" class="cell" style="padding: 5px;">{{ $item->CantidadUsada }}</td>
                    <td colspan="6" class="cell" style="padding: 5px;">{{ $item->ObservacionesMedicamentos }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="18" class="cell" style="padding: 5px; text-align: center;">No se registraron medicamentos.</td>
                </tr>
            @endforelse
        </table>
    @endisset
    @isset($reporteequiporopa)
        <table style="font-size: .7rem; width: 100%; border-collapse: collapse; margin-top: 15px;" border="1">
            <tr style="background-color: #f0f0f0;">
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">TIPO INSTRUMENTO</th>
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">NOMBRE</th>
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">PROCEDENCIA</th>
            </tr>
            @if ($reporteequiporopa->isNotEmpty())
                @php $primerItem = $reporteequiporopa->first(); @endphp
                <tr>
                    <td colspan="6" class="cell" style="padding: 5px;">Equipo Ropa</td>
                    <td colspan="6" class="cell" style="text-align: center;">{{ $primerItem->Nombre }}</td>
                    <td colspan="6" class="cell" style="text-align: center;">{{ $primerItem->Procedencia }}</td>
                </tr>
            @else
                <tr>
                    <td colspan="18" class="cell" style="padding: 5px; text-align: center;">No se registraron datos de equipo ropa.</td>
                </tr>
            @endif

            <tr style="background-color: #f0f0f0;">
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">CONTENIDO</th>
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">CANTIDAD</th>
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">OBSERVACIONES</th>
            </tr>

            @forelse ($reporteequiporopa as $item)
                <tr>
                    <td colspan="6" class="cell" style="padding: 5px;">{{ $item->Contenido }}</td>
                    <td colspan="6" class="cell" style="text-align: center;">{{ $item->Cantidad }}</td>
                    <td colspan="6" class="cell" style="padding: 5px;">{{ $item->Observaciones }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="18" class="cell" style="padding: 5px; text-align: center;">No hay contenido registrado.</td>
                </tr>
            @endforelse
        </table>
    @endisset
    @isset($reporteequipobiomedico)
        <table style="font-size: .7rem; width: 100%; border-collapse: collapse; margin-top: 15px;" border="1">
            <tr style="background-color: #f0f0f0;">
                <th colspan="18" class="cell" style="padding: 5px; text-align: center;">TIPO INSTRUMENTO</th>
            </tr>
            <tr>
                <td colspan="18" class="cell" style="padding: 5px;">Equipos Biomédicos</td>
            </tr>
            <tr style="background-color: #f0f0f0;">
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">NOMBRE</th>
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">CANTIDAD</th>
                <th colspan="6" class="cell" style="padding: 5px; text-align: center;">OBSERVACIONES</th>
            </tr>
            @forelse ($reporteequipobiomedico as $item)
                <tr>
                    <td colspan="6" class="cell" style="padding: 5px;">{{ $item->Nombre }}</td>
                    <td colspan="6" class="cell" style="text-align: center;">{{ $item->Cantidad }}</td>
                    <td colspan="6" class="cell" style="padding: 5px;">{{ $item->Observaciones }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="18" class="cell" style="padding: 5px; text-align: center;">No se registraron equipos biómedicos.</td>
                </tr>
            @endforelse
        </table>
    @endisset
</body>
</html>
