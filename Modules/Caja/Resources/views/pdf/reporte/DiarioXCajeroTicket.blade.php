@extends('layouts.ticket.ticketGenerico')

@section('cuerpo')
    <div>
        ID Caja: {{ $gestion->IdGestionCaja }} <br>
        F.Apertura: {{ $gestion->FechaApertura }} <br>
        F.Cierre: {{ $gestion->FechaCierre }} <br>
        Cajero: {{ $gestion->Cajero->ApellidosNombres }} <br>
        TURNO: {{ $gestion->Turno->Descripcion }} <br>
    </div>
    <div>
        @php
            $comprobantes = $gestion->Comprobantes;
            $devoluciones = $gestion->Devoluciones;
            $dev_grouped = $devoluciones->groupBy('comprobante.TipoOrigen');
            $bills_origen = $comprobantes
                ->sortBy('TipoOrigen')
                ->groupBy('TipoOrigen')
                ->mapWithKeys(function ($group, $key) {
                    return [
                        $key => $group->sortBy('TipoComprobante.Descripcion')->groupBy('TipoComprobante.Descripcion'),
                    ];
                });
            $subtotal = 0;
            $exoneraciones = 0;
            $total = 0;
            $devuelto = 0;
        @endphp
        @foreach ($bills_origen as $keyO => $origen)
            <div style="margin-top: 5px"><strong>{{ $keyO }}</strong></div>
            @foreach ($origen as $keyT => $tipo)
                <div style="margin-bottom: 5px"><strong>---------- {{ $keyT }}</strong></div>
                <div>
                    <table class="no-collapse custom-table">
                        <thead>
                            <tr>
                                <th>SERIE</th>
                                <th>NUMERO</th>
                                <th>SUBT.</th>
                                <th>EXON.</th>
                                <th>TOTAL</th>
                                <th>ESTADO</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tipo as $comprobante)
                                @php
                                    $subtotal += $comprobante->SubTotal;
                                    $exoneraciones += $comprobante->Exoneraciones;
                                    $total += $comprobante->Total;
                                @endphp
                                <tr>
                                    <td>{{ $comprobante->NroSerie }}</td>
                                    <td>{{ $comprobante->NroDocumento }}</td>
                                    <td>{{ number_format($comprobante->SubTotal, 2) }}</td>
                                    <td>{{ number_format($comprobante->Exoneraciones, 2) }}</td>
                                    <td>{{ number_format($comprobante->Total, 2) }}</td>
                                    <td>{{ strtoupper($comprobante->Estado->Descripcion) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
            @foreach ($dev_grouped as $keyOD => $devs)
                @if ($keyOD == $keyO)
                    <div class="sub-title" style="text-align: left"><strong>---------- N.CREDITO</strong> </div>
                    <table class="no-collapse custom-table">
                        <thead>
                            <tr>
                                <th>SERIE</th>
                                <th>NUMERO</th>
                                <th>SUBT.</th>
                                <th>EXON.</th>
                                <th>TOTAL</th>
                                <th>ESTADO</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($devs as $row)
                                @php
                                    $subtotal -= $row->Comprobante->SubTotal;
                                    $exoneraciones -= $row->Comprobante->Exoneraciones;
                                    $total -= $row->Comprobante->Total;
                                @endphp
                                <tr>
                                    <td>{{ $row->Serie }}</td>
                                    <td>{{ $row->Correlativo }}</td>
                                    <td>{{ number_format($row->Comprobante->SubTotal, 2) }}</td>
                                    <td>{{ number_format($row->Comprobante->Exoneraciones, 2) }}</td>
                                    <td>{{ number_format($row->Comprobante->Total, 2) }}</td>
                                    <td>{{ strtoupper($row->Estado->Descripcion) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            @endforeach
        @endforeach
        <div>
            <h4>RESUMEN DE CAJA</h4>
        </div>
        <div>
            SUBTOTAL:
            <span style="float: right;">{{ $subtotal }}</span>
        </div>
        <div>
            EXONERACIONES:
            <span style="float: right;">{{ $exoneraciones }}</span>
        </div>
        <div>
            DEVUELTO:
            <span style="float: right;">{{ $devuelto }}</span>
        </div>
        <div>
            TOTAL RECAUDADO:
            <span style="float: right;">{{ $total }}</span>
        </div>

        <div>
            Observaciones:
        </div>

        <div style="margin-top: 45px; text-align: center;">
            .......................................
        </div>
        <div style="text-align: center;">
            Firma Cajero
        </div>
        <div style="margin-top: 45px; text-align: center;">
            .......................................
        </div>
        <div style="text-align: center;">
            Firma Recepción
        </div>
        <style type="text/css">
            .text-label {
                background-color: #f4f2f2;
            }

            table.custom-table th {
                font-weight: bold;
            }

            .custom-table th,
            .custom-table td {
                border: 1px solid #ddd;
                padding: 2px;
                text-align: center;
                font-size: 9px;
            }
        </style>
    @endsection
