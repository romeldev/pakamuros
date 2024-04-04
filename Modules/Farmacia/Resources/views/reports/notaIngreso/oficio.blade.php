@extends('farmacia::layouts.oficio.body')
@php
    $mov = $ingreso->movimiento;
    $documento = $mov->tipoConcepto->Concepto . ' - N°' . $ingreso->MovNumero;
@endphp
@endphp
@section('documento', 'NOTA DE INGRESO')
@section('documentoSc', 'DEVOLUCIÓN DEL PACIENTE - 20123144554')
@section('body')
    <table width="100%">
        <tr>
            <td width="70%">
                <b>ALM.DESTINO: </b>
                {{ '(' . $mov->destino->codigoSISMED . ') ' . capitalize($mov->destino->descripcion) }}
            </td>
            <td width="30%">
                <b>N°MOVIMIENTO: </b>
                {{ $ingreso->MovNumero }}
            </td>
        </tr>
        <tr>
            <td>
                <b>ALM.ORIGEN: </b>
                {{ '(' . $mov->origen->codigoSISMED . ') ' . capitalize($mov->origen->descripcion) }}
            </td>
            <td>
                <b>FECHA MOV: </b>
                {{ $mov->fechaCreacion->format('d/m/Y h:i A') }}
            </td>
        </tr>
        @if ($mov->DocumentoIdtipo != 22)
            <tr>
                <td colspan="2">
                    <b>{{ $mov->TipoDocumento->Nombre }}:</b>
                    {{ $mov->DocumentoNumero }}
                </td>
            </tr>
        @endif
        @if ($ingreso->paciente)
            <tr>
                <td colspan="2">
                    <b>PACIENTE:</b>
                    {{ implode(' ', [$ingreso->paciente->NroHistoriaClinica, capitalize($ingreso->paciente->FullName)]) }}
                </td>
            </tr>
        @endif
        @if ($ingreso->atencion->exists)
            <tr>
                <td colspan="2">
                    <b>N°CUENTA:</b>
                    {{ $ingreso->atencion->IdCuentaAtencion . ' - ' . $ingreso->atencion->InfoText }}
                </td>
            </tr>
        @endif
    </table>
    <table width="100%" style="page-break-inside: avoid!important;" class="no-collapse with-bg">
        <tr>
            <th class="text-left">PRODUCTO</th>
            <th class="text-center" width="10%">UM</th>
            <th class="text-center" width="13%">CANT</th>
            <th class="text-center" width="13%">P.UNIT</th>
            <th class="text-right" width="13%">TOTAL</th>
        </tr>
        @foreach ($mov->detalles as $detalle)
            <tr>
                <td class="style-detalles text-left">{{ $detalle->bien->Nombre }}</td>
                <td class="style-detalles align-top text-center">
                    {{ substr($detalle->bien->FormaFarmaceutica, 0, 3) }}
                </td>
                <td class="style-detalles align-top text-center">{{ $detalle->Cantidad }}</td>
                <td class="style-detalles align-top text-center">{{ formatMoney($detalle->Precio) }}</td>
                <td class="style-detalles  align-top text-right">{{ formatMoney($detalle->Total) }}</td>
            </tr>
        @endforeach
        <tr>
            <td class="style-detalles  align-top text-left">
                TOTAL:
            </td>
            <td colspan="4" class="style-detalles  align-top text-right">
                {{ formatMoney($mov->detalles->sum('Total')) }}
            </td>
        </tr>
    </table>
@endsection

<style>
    table.with-bg th {
        border: 1px solid #ddd;
    }

    .with-bg tr th,
    td {
        border: 1px solid #ddd;
        padding: 2px;
    }

    .with-bg tr:nth-child(even) {
        background-color: #f2f2f2;
    }
</style>
