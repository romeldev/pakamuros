<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>REPORTE DE ENFERMERIA</title>

    {{-- @php cssInline('balanceH/style.css'); @endphp --}}
    {!! cssInline('/css/enfermeria.css') !!}
    {{-- <link rel="stylesheet" href="{{ asset('balanceH/style.css') }}"> --}}
</head>


@extends('centroquirurgico::layouts.reporte')

@section('content')
    @php
        $contenido = $reporteChequeoPreSop->Contenido ?? [];
        $items = is_array($contenido['Items'] ?? null) ? $contenido['Items'] : [];
        $diagnosticos = is_array($contenido['DiagnosticosPreSop'] ?? null) ? $contenido['DiagnosticosPreSop'] : [];
        $cirugias = is_array($contenido['CirugiasPropuestas'] ?? null) ? $contenido['CirugiasPropuestas'] : [];
    @endphp

    {{-- @include('centroquirurgico::reports.reporte-header', [
        'title' => 'CHEQUEO PRE SOP',
        'diagnosticos' => $diagnosticos,
        'cirugias' => $cirugias
    ]) --}}
    <table style="font-size: .9rem">
        <thead>
            <tr>
                <td style="height: 10px; font-size: 1.6rem; padding-bottom: 10px; text-align: center;" class="bn" colspan="12">
                    <strong> REPORTE PRE SOP </strong>
                </td>
            </tr>
            @include('centroquirurgico::reports.cabeceraChequeo')
        </thead>
    </table>

    <br>

    <table class="table">
        <tr class="grey text-bold">
            <td class="text-center" width="30">N°</td>
            <td class="text-center">ITEMS</td>
            <td class="text-center" width="30">SI</td>
            <td class="text-center" width="30">NO</td>
        </tr>

        @foreach ($items as $key => $item)
            <tr>
                <td class="text-center">{{ $key + 1 }}</td>
                <td>{{ $item['Descripcion'] ?? '' }}</td>
                <td class="text-center">{{ ($item['Respuesta'] ?? '') == 'SI' ? 'X' : '' }}</td>
                <td class="text-center">{{ ($item['Respuesta'] ?? '') == 'NO' ? 'X' : '' }}</td>
            </tr>
        @endforeach
    </table>
@endsection
</html>