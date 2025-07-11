@extends('farmacia::layouts.oficio.body')
@php
    $mov = $ingreso->Movimiento;
    $documentoSc =
        $mov->DocumentoIdtipo != 22
            ? $mov->TipoDocumento->Nombre . ' - N°' . $mov->DocumentoNumero
            : $mov->tipoConcepto->Concepto . ' - N°' . $ingreso->MovNumero;
@endphp
@endphp
@section('documento', 'NOTA DE INGRESO')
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
        <tr>
            <td colspan="2">
                <b>CREADO POR:</b>
                {{ $ingreso->Movimiento->empleado->FullName }}
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <b>OBSERVACIONES:</b>
                {{ $mov->Observaciones }}
            </td>
        </tr>
    </table>
    <table width="100%" style="page-break-inside: avoid!important;" class="no-collapse with-bg">
        <tr>
            <th class="text-left" colspan="2">PRODUCTO</th>
            <th class="text-center" width="5%">UM</th>
            <th class="text-center" width="11%">LOTE</th>
            <th class="text-center" width="10%">F.VEN.</th>
            <th class="text-center" width="10%">REG.SAN</th>
            <th class="text-center" width="9%">CANT</th>
            <th class="text-center" width="10%">P.COMPRA</th>
            <th class="text-center" width="9%">P.VENTA</th>
            <th class="text-right" width="10%">TOTAL</th>
        </tr>
        @foreach ($mov->Detalles as $detalle)
            <tr>
                <td class="style-detalles text-left" width="8%">{{ $detalle->bien->Codigo }}</td>
                <td class="style-detalles text-left">{{ $detalle->bien->Nombre }}</td>
                <td class="style-detalles align-top text-center">
                    {{ substr($detalle->bien->FormaFarmaceutica, 0, 3) }}
                </td>
                <td class="style-detalles align-top text-center">{{ $detalle->Lote }}</td>
                <td class="style-detalles align-top text-center">{{ $detalle->FechaVencimiento->format('d/m/Y') }}</td>
                <td class="style-detalles align-top text-center">{{ $detalle->RegistroSanitario }}</td>
                <td class="style-detalles align-top text-center">{{ $detalle->Cantidad }}</td>
                <td class="style-detalles align-top text-center">{{ formatMoney($detalle->PrecioCompraLote) }}</td>
                <td class="style-detalles align-top text-center">{{ formatMoney($detalle->Precio) }}</td>
                <td class="style-detalles  align-top text-right">{{ formatMoney($detalle->Total) }}</td>
            </tr>
        @endforeach
        <tr>
            <td class="style-detalles  align-top text-left" colspan="2">
                TOTAL:
            </td>
            <td colspan="7" class="style-detalles  align-top text-right">
                {{ formatMoney($mov->Detalles->sum('Total')) }}
            </td>
        </tr>
    </table>
@endsection
