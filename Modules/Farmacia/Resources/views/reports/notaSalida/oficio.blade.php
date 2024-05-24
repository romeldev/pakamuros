@extends('farmacia::layouts.oficio.body')
@php
    $mov = $salida;
    $documentoSc =
        $mov->DocumentoIdtipo != 22
            ? $mov->TipoDocumento->Nombre . ' - N°' . $mov->DocumentoNumero
            : $mov->tipoConcepto->Concepto . ' - N°' . $ingreso->MovNumero;
@endphp
@endphp
@section('documento', 'NOTA DE SALIDA')
@section('documentoSc', $documentoSc)
@section('body')
    <table width="100%" class="with-bg">
        <tr>
            <td width="70%">
                <b>ALM.DESTINO: </b>
                {{ '(' . $mov->destino->codigoSISMED . ') ' . capitalize($mov->destino->descripcion) }}
            </td>
            <td width="30%">
                <b>N°MOV: </b>
                {{ $salida->MovNumero }}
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
        {{-- @if ($mov->DocumentoIdtipo != 22)
            <tr>
                <td colspan="2">
                    <b>{{ $mov->TipoDocumento->Nombre }}:</b>
                    {{ $mov->DocumentoNumero }}
                </td>
            </tr>
        @endif --}}
        @if ($salida->paciente)
            <tr>
                <td colspan="2">
                    <b>PACIENTE:</b>
                    {{ implode(' ', [$salida->paciente->NroHistoriaClinica, capitalize($salida->paciente->FullName)]) }}
                </td>
            </tr>
        @endif
        @if (trim($salida->Observaciones) > 0)
            <tr>
                <td colspan="2">
                    {{ $salida->Observaciones }}
                </td>
            </tr>
        @endif
    </table>
    <table width="100%" style="page-break-inside: avoid!important;" class="no-collapse with-bg">
        <tr>
            <th class="text-left" colspan="2">PRODUCTO</th>
            <th class="text-center" width="5%">UM</th>
            <th class="text-center" width="11%">LOTE</th>
            <th class="text-center" width="10%">F.VEN.</th>
            <th class="text-center" width="10%">REG.SAN</th>
            <th class="text-center" width="9%">CANT</th>
            <th class="text-center" width="10%">P.UNIT</th>
            <th class="text-right" width="10%">TOTAL</th>
        </tr>
        @foreach ($mov->detalles as $detalle)
            <tr>
                <td class="style-detalles text-left" width="13%">{{ $detalle->bien->Codigo }}</td>
                <td class="style-detalles text-left">{{ $detalle->bien->Nombre }}</td>
                <td class="style-detalles align-top text-center">
                    {{ substr($detalle->bien->FormaFarmaceutica, 0, 3) }}
                </td>
                <td class="style-detalles align-top text-center">{{ $detalle->Lote }}</td>
                <td class="style-detalles align-top text-center">{{ $detalle->FechaVencimiento->format('d/m/Y') }}</td>
                <td class="style-detalles align-top text-center">{{ $detalle->RegistroSanitario }}</td>
                <td class="style-detalles align-top text-center">{{ $detalle->Cantidad }}</td>
                <td class="style-detalles align-top text-center">{{ formatMoney($detalle->Precio) }}</td>
                <td class="style-detalles  align-top text-right">{{ formatMoney($detalle->Total) }}</td>
            </tr>
        @endforeach
        <tr>
            <td class="style-detalles  align-top text-left" colspan="2">
                TOTAL:
            </td>
            <td colspan="7" class="style-detalles  align-top text-right">
                {{ formatMoney($mov->detalles->sum('Total')) }}
            </td>
        </tr>
    </table>
@endsection
