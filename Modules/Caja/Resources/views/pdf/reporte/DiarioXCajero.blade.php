<html>
@php
    $comprobantes = $gestion->Comprobantes;
    $devoluciones = $gestion->Devoluciones;
    $dev_grouped = $devoluciones->groupBy('comprobante.TipoOrigen');
    $bills_origen = $comprobantes->groupBy('TipoOrigen')->mapWithKeys(function ($group, $key) {
        return [$key => $group->groupBy('tipoComprobante.Descripcion')];
    });
@endphp

<body>
    <table class="full-width">
        <tr>
            <td width="12%" class="text-label">ID. CAJA:</td>
            <td width="38%">{{ $gestion->IdGestionCaja }}</td>
            <td width="12%" class="text-label">TURNO:</td>
            <td width="38%">{{ $gestion->Turno->Descripcion }}</td>
        </tr>
        <tr>
            <td class="text-label">F. APERTURA:</td>
            <td>{{ $gestion->FechaApertura }}</td>
            <td class="text-label">F. CIERRE:</td>
            <td>{{ $gestion->FechaCierre }}</td>
        </tr>
        <tr>
            <td class="text-label">CAJERO:</td>
            <td colspan="3">{{ $gestion->Cajero->ApellidosNombres }}</td>
        </tr>
    </table>
    <hr style="margin-bottom: 0px;">
    <h4 style="margin: 0px;"><strong>REPORTE DETALLADO POR COMPROBANTES</strong></h4>
    <hr style="margin: 0px;">

    @php
        $subtotal = 0;
        $exoneraciones = 0;
        $total = 0;
        $devuelto = 0;
    @endphp
    @foreach ($bills_origen as $keyO => $bills_tipo)
        @php
            // Subtotal grupal
            $subTotalGrupal = 0;
            $exoneracionGrupal = 0;
            $totalGrupal = 0;
        @endphp
        <div class="sub-title" style="text-align: left">{{ $keyO }}</div>
        @foreach ($bills_tipo as $keyT => $bills)
            <div class="sub-title" style="text-align: left">----------→ {{ strtoupper($keyT) }}</div>
            <table class="full-width mt-10 mb-10 custom-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>SERIE</th>
                        <th>NUMERO</th>
                        <th>PAC / RAZÓN SOCIAL</th>
                        <th>SUBT.</th>
                        <th>EXON.</th>
                        <th>TOTAL</th>
                        <th>ESTADO</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bills as $comprobante)
                        @php
                            $subTotalGrupal += $comprobante->SubTotal;
                            $exoneracionGrupal += $comprobante->Exoneraciones;
                            $totalGrupal += $comprobante->Total;

                            $subtotal += $comprobante->SubTotal;
                            $exoneraciones += $comprobante->Exoneraciones;
                            $total += $comprobante->Total;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $comprobante->NroSerie }}</td>
                            <td>{{ $comprobante->NroDocumento }}</td>
                            <td style="text-align: left!important;">{{ $comprobante->RazonSocialFinal }}</td>
                            <td>{{ number_format($comprobante->SubTotal, 2) }} </td>
                            <td>{{ number_format($comprobante->Exoneraciones, 2) }}</td>
                            <td>{{ number_format($comprobante->Total, 2) }}</td>
                            <td>{{ $comprobante->Estado->Descripcion }}</td>
                        </tr>
                    @endforeach
                    <tr class="bg bg-grey">
                        <th colspan="4">RESUMEN → &nbsp; &nbsp;</th>
                        <th>{{ number_format($subTotalGrupal, 2) }}</th>
                        <th>{{ number_format($exoneracionGrupal, 2) }}
                        </th>
                        <th>{{ number_format($totalGrupal, 2) }}</th>
                        <th></th>
                    </tr>
                </tbody>
            </table>
        @endforeach
        @foreach ($dev_grouped as $keyOD => $devs)
            @if ($keyOD == $keyO)
                <div class="sub-title" style="text-align: left">----------→ N.CREDITO </div>
                <table class="full-width mt-10 mb-10 custom-table">
                    <thead>
                        <tr>
                            <th>SERIE</th>
                            <th>NUMERO</th>
                            <th>PAC / RAZÓN SOCIAL</th>
                            <th>SUBT.</th>
                            <th>EXON.</th>
                            <th>TOTAL</th>
                            <th>ESTADO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($devs as $row)
                            @php
                                $subTotalGrupal -= $row->Comprobante->SubTotal;
                                $exoneracionGrupal -= $row->Comprobante->Exoneraciones;
                                $totalGrupal -= $row->Comprobante->Total;

                                $subtotal -= $row->Comprobante->SubTotal;
                                $exoneraciones -= $row->Comprobante->Exoneraciones;
                                $total -= $row->Comprobante->Total;
                            @endphp
                            <tr>
                                <td>{{ $row->Serie }}</td>
                                <td>{{ $row->Correlativo }}</td>
                                <td>{{ $row->Comprobante->RazonSocialFinal }}</td>
                                <td>{{ number_format($row->Comprobante->SubTotal, 2) }}</td>
                                <td>{{ number_format($row->Comprobante->Exoneraciones, 2) }}</td>
                                <td>{{ number_format($row->Comprobante->Total, 2) }}</td>
                                <td>{{ $row->DescripcionEstado }}</td>
                            </tr>
                        @endforeach
                        <tr class="bg bg-grey">
                            <th colspan="3" class="desc-9 text-right font-none">RESUMEN → &nbsp; &nbsp;</th>
                            <th>{{ number_format($subTotalGrupal, 2) }}</th>
                            <th>{{ number_format($exoneracionGrupal, 2) }} </th>
                            <th>{{ number_format($totalGrupal, 2) }}</th>
                            <th></th>
                        </tr>
                    </tbody>
                </table>
            @endif
        @endforeach
    @endforeach
</body>

</html>
<style>
    .text-label {
        background-color: #f4f2f2;
    }

    table.custom-table th {
        border: 1px solid #ddd;
        font-weight: bold;
    }

    .custom-table th,
    .custom-table td {
        border: 1px solid #ddd;
        padding: 2px;
        text-align: center;
        font-size: 10px;
    }

    .custom-table tr:nth-child(even) {
        background-color: #f2f2f2;
    }
</style>
