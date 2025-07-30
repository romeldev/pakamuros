<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>REPORTE DE ENFERMERIA</title>
    {!! cssInline('/css/anestesiologo.css') !!}
</head>
@php
    $tipo = $reporteChequeoPreSop->Tipo ?? [];
    $contenido = $reporteChequeoPreSop->Contenido ?? [];
    $items = is_array($contenido['Items'] ?? null) ? $contenido['Items'] : [];
    $diagnosticos = is_array($contenido['DiagnosticosPreSop'] ?? null) ? $contenido['DiagnosticosPreSop'] : [];
    $cirugias = is_array($contenido['CirugiasPropuestas'] ?? null) ? $contenido['CirugiasPropuestas'] : [];

    $programacion = $reporteChequeoPreSop->Programacion;
    $atencion = $programacion->Atencion;
    $paciente = $atencion->Paciente;
    $filiacion = $atencion->DatosAdicionales->SisFiliacion;
    $estancia = $atencion->ServicioEgreso;
    $estanciaA = $atencion->EstanciaActual;
@endphp
<table style="font-size: .9rem">
    <thead>
        <tr>
            <td style="height: 10px; font-size: 1.6rem; padding-bottom: 10px; text-align: center;" class="bn"
                colspan="12">
                <strong> REPORTE {{ strtoupper(str_replace('-', ' ', $tipo)) }}</strong>
            </td>
        </tr>
    </thead>
</table>
<br>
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
        <td class="cell" colspan="8" style="padding: 5px; text-align: center;"><strong>APELLIDO MATERNO</strong> </td>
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
    {{-- @include('enfermeria::reports.balanceHidrico.ingresosEgresos') --}}
</table>
@if ($tipo == 'chequeo-pre-sop')
    <table style="font-size: .7rem; width: 100%; border-collapse: collapse; margin-top: 15px;" border="1">
        <tr style="background-color: #f0f0f0;">
            <td class="cell" style="padding: 5px; text-align: center;" width="30">N°</td>
            <td class="cell" style="padding: 5px; text-align: center;">ITEMS</td>
            <td class="cell" style="padding: 5px; text-align: center;" width="30">SI</td>
            <td class="cell" style="padding: 5px; text-align: center;" width="30">NO</td>
            <td class="cell" style="padding: 5px; text-align: center;">OBSERVACIONES</td>
        </tr>
        @foreach ($items as $key => $item)
            <tr>
                <td class="cell" style="text-align: center;">{{ $key + 1 }}</td>
                <td>{{ $item['Descripcion'] ?? '' }}</td>
                <td class="cell" style="text-align: center;">{{ ($item['Respuesta'] ?? '') == 'SI' ? 'X' : '' }}</td>
                <td class="cell" style="text-align: center;">{{ ($item['Respuesta'] ?? '') == 'NO' ? 'X' : '' }}</td>
                <td>{{ $item['Observacion'] ?? '' }}</td>
            </tr>
        @endforeach
    </table>
    <br><br><br><br>
    <table style="border: none; border-collapse: collapse; width: 100%; margin-top:40px">
        <tr>
            <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px; font-weight: bold;">FIRMA DE LICENCIADO(A) QUE REPORTA</span>
            </td>
            <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px; font-weight: bold;">FIRMA DEL LICENCIADO(A) SOP</span>
            </td>
        </tr>
    </table>
@else
    {{-- <h3>Entrada</h3>
    <br> --}}
    <table style="font-size: .7rem; width: 100%; border-collapse: collapse; margin-top: 15px;" border="1">
        <tr style="background-color: #f0f0f0;">
            <td class="cell" style="padding: 5px; text-align: center; font-weight: bold;" colspan="4">ENTRADA </td>
        </tr>
        <tr style="background-color: #f0f0f0;">
            <td class="cell" style="padding: 5px; text-align: center;" width="30">N°</td>
            <td class="cell" style="padding: 5px; text-align: center;">DESCRIPCIÓN</td>
            <td class="cell" style="padding: 5px; text-align: center;" width="30">RESPUESTA</td>
            <td class="cell" style="padding: 5px; text-align: center;">OBSERVACIONES</td>
        </tr>
        @php
            $entrada = $reporteChequeoPreSop->detalleLVCS->firstWhere('Tipo', 'Entrada');
            $itemsEntrada = $entrada->Contenido['Items'] ?? [];

            $observaciones = collect($itemsEntrada)
                ->filter(fn($i) => str_contains(strtolower($i['IdItem']), 'observacion'))
                ->pluck('Respuesta')
                ->values();
            $itemsNormales = collect($itemsEntrada)
                ->reject(fn($i) => str_contains(strtolower($i['IdItem']), 'observacion'))
                ->values();

            // Distribución exacta de observaciones
            $obsDistribution = [3, 3, 2, 1];
            $obsIndex = 0;
            $rowIndex = 0;
        @endphp
        @foreach ($itemsNormales as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item['Descripcion'] ?? '' }}</td>
                <td class="text-center">{{ $item['Respuesta'] ?? '' }}</td>
                @php
                    // Determinar si es la primera fila de una observación
                    $startIndex = array_sum(array_slice($obsDistribution, 0, $obsIndex));
                    $rowspan = $obsDistribution[$obsIndex] ?? 1;
                @endphp
                @if ($index === $startIndex && isset($observaciones[$obsIndex]))
                    <td rowspan="{{ $rowspan }}">{{ $observaciones[$obsIndex] }}</td>
                    @php $obsIndex++; @endphp
                @endif
            </tr>
        @endforeach
    </table>
    {{-- <hr>
    <h3>Pausa</h3> --}}
    <br>
    <table style="font-size: .7rem; width: 100%; border-collapse: collapse; margin-top: 15px;" border="1">
        <tr style="background-color: #f0f0f0;">
            <td class="cell" style="padding: 5px; text-align: center; font-weight: bold;" colspan="4">PAUSA</td>
        </tr>
        <tr style="background-color: #f0f0f0;">
            <td class="cell" style="padding: 5px; text-align: center;" width="30">N°</td>
            <td class="cell" style="padding: 5px; text-align: center;">DESCRIPCIÓN</td>
            <td class="cell" style="padding: 5px; text-align: center;" width="30">RESPUESTA</td>
            <td class="cell" style="padding: 5px; text-align: center;">OBSERVACIONES</td>
        </tr>
        @php
            $pausa = $reporteChequeoPreSop->detalleLVCS->firstWhere('Tipo', 'Pausa');
            $itemsPausa = $pausa->Contenido['Items'] ?? [];

            $observaciones = collect($itemsPausa)
                ->filter(fn($i) => str_contains(strtolower($i['IdItem']), 'observacion'))
                ->pluck('Respuesta')
                ->values();

            $itemsNormales = collect($itemsPausa)
                ->reject(fn($i) => str_contains(strtolower($i['IdItem']), 'observacion'))
                ->values();

            $obsDistribution = [2, 3, 2];
            $obsIndex = 0;
        @endphp
        @foreach ($itemsNormales as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item['Descripcion'] ?? '' }}</td>
                <td class="text-center">{{ $item['Respuesta'] ?? '' }}</td>

                @php
                    $startIndex = array_sum(array_slice($obsDistribution, 0, $obsIndex));
                    $rowspan = $obsDistribution[$obsIndex] ?? 1;
                @endphp

                @if ($index === $startIndex && isset($observaciones[$obsIndex]))
                    <td rowspan="{{ $rowspan }}">{{ $observaciones[$obsIndex] }}</td>
                    @php $obsIndex++; @endphp
                @endif
            </tr>
        @endforeach
    </table>
    <br>
    {{-- <h3>Salida</h3> --}}

    <table style="font-size: .7rem; width: 100%; border-collapse: collapse; margin-top: 15px;" border="1">
        <tr style="background-color: #f0f0f0;">
            <td class="cell" style="padding: 5px; text-align: center; font-weight: bold;" colspan="4">SALIDA </td>
        </tr>
        <tr style="background-color: #f0f0f0;">
            <td class="cell" style="padding: 5px; text-align: center;" width="30">N°</td>
            <td class="cell" style="padding: 5px; text-align: center;">DESCRIPCIÓN</td>
            <td class="cell" style="padding: 5px; text-align: center;" width="30">RESPUESTA</td>
            <td class="cell" style="padding: 5px; text-align: center;">OBSERVACIONES</td>
        </tr>
        @php
            $salida = $reporteChequeoPreSop->detalleLVCS->firstWhere('Tipo', 'Salida');
            $itemsSalida = $salida->Contenido['Items'] ?? [];

            $observaciones = collect($itemsSalida)
                ->filter(fn($i) => str_contains(strtolower($i['IdItem']), 'observacion'))
                ->pluck('Respuesta')
                ->values();

            $itemsNormales = collect($itemsSalida)
                ->reject(fn($i) => str_contains(strtolower($i['IdItem']), 'observacion'))
                ->values();
        @endphp
        @foreach ($itemsNormales as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item['Descripcion'] ?? '' }}</td>
                <td class="text-center">{{ $item['Respuesta'] ?? '' }}</td>
                <td>{{ $observaciones[$index] ?? '' }}</td>
            </tr>
        @endforeach
    </table>
    <br><br><br><br>
    <table style="border: none; border-collapse: collapse; width: 100%; margin-top:40px">
        <tr>
            <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
                <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
                <span style="display: block; margin-top: 5px; font-weight: bold;">FIRMA DEL LICENCIADO(A) SOP</span>
            </td>
        </tr>
    </table>
@endif
{{-- @endsection --}}

</html>
