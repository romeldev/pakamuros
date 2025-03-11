<html>
@php
    $comprobantes = $gestion->Comprobantes;
    $devoluciones = $gestion->Devoluciones;
    $dev_grouped = $devoluciones->groupBy('comprobante.TipoOrigen');
    $bills_origen = $comprobantes
        ->sortBy('TipoOrigen')
        ->groupBy('TipoOrigen')
        ->mapWithKeys(function ($group, $key) {
            return [
                $key => $group
                    ->sortBy('TipoComprobante.Descripcion')
                    ->sortBy('NroSerie')
                    ->sortBy('NroDocumento')
                    ->groupBy('TipoComprobante.Descripcion'),
            ];
        });
    $detalles = $detalles
        ->sortBy('TipoOrigen')
        ->groupBy('TipoOrigen')
        ->mapWithKeys(function ($group, $key) {
            return [$key => $group->sortBy('Nombre')];
        });
    $subtotal = 0;
    $exoneraciones = 0;
    $total = 0;
    $devuelto = 0;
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
    <hr style="margin-bottom: 0px;" />
    <h4 style="margin: 0px;"><strong>REPORTE DETALLADO POR COMPROBANTES</strong></h4>
    <hr style="margin: 0px;" />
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
            <table class="full-width mt-10 mb-10 custom-table table-unbreaker">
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
                            if ($comprobante->IdEstadoComprobante == 4) {
                                $subTotalGrupal += $comprobante->SubTotal;
                                $exoneracionGrupal += $comprobante->Exoneraciones;
                                $totalGrupal += $comprobante->Total;

                                $subtotal += $comprobante->SubTotal;
                                $exoneraciones += $comprobante->Exoneraciones;
                                $total += $comprobante->Total;
                            }
                        @endphp
                        <tr style="{{ $comprobante->IdEstadoComprobante == 4 ? '' : 'background-color: #ffcccc ' }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $comprobante->NroSerie }}</td>
                            <td>{{ $comprobante->NroDocumento }}</td>
                            <td style="text-align: left!important;">{{ $comprobante->RazonSocialFinal }}</td>
                            <td>{{ number_format($comprobante->SubTotal, 2) }} </td>
                            <td>{{ number_format($comprobante->Exoneraciones, 2) }}</td>
                            <td>{{ number_format($comprobante->Total, 2) }}</td>
                            <td>{{ strtoupper($comprobante->Estado->Descripcion) }}</td>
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
                                <td>{{ $row->Estado->Descripcion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        @endforeach
    @endforeach
    {{-- DETALLLES --}}
    @if ($detalles->count() > 0)
        <hr style="margin-bottom: 0px;">
        <h4 style="margin: 0px;"><strong>REPORTE DETALLADO POR PRODUCTOS</strong></h4>
        <hr style="margin: 0px;">
        @foreach ($detalles as $key => $contenido)
            @php
                // Subtotal grupal
                $subTotalGrupal = 0;
                $exoneracionGrupal_a = 0;
            @endphp
            <div class="sub-title" style="text-align: left">{{ $key }}</div>
            <table class="full-width mt-10 mb-10 custom-table table-unbreaker">
                <thead class="">
                    <tr>
                        <th width="10px">#</th>
                        <th width="60px">CÓDIGO</th>
                        <th width="480px">NOMBRE</th>
                        <th width="80px">CANTIDAD</th>
                        <th width="80px">P. UNIT.</th>
                        <th width="80px">SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contenido as $contenidoFila)
                        @php
                            if ($contenidoFila->comprobante->IdEstadoComprobante == 4) {
                                $subTotalFila = $contenidoFila->Cantidad * $contenidoFila->PrecioUnitario;
                                $exoneracionGrupal_a += $contenidoFila->Descuento;
                                if ($contenidoFila->Descuento > 0) {
                                    $subTotalFila = 0;
                                }
                                $subTotalGrupal += $subTotalFila;
                            }
                        @endphp
                        <tr
                            style="{{ $contenidoFila->comprobante->IdEstadoComprobante == 4 ? '' : 'background-color: #ffcccc ' }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $contenidoFila->Codigo }}</td>
                            <td style="text-align: left">{{ $contenidoFila->Nombre }}</td>
                            <td>{{ number_format($contenidoFila->Cantidad, 2) }}</td>
                            <td>{{ number_format($contenidoFila->PrecioUnitario, 2) }}</td>
                            <td>{{ number_format($subTotalFila, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="bg bg-grey">
                        <th colspan="5" class="text-right font-none">RESUMEN → &nbsp; &nbsp;</th>
                        <th>{{ number_format($subTotalGrupal, 2) }}</th>
                    </tr>
                </tbody>
            </table>
        @endforeach
    @endif
    {{-- RESUMEN --}}
    <table class="full-width">
        <tr>
            <td class="text-left">
                <h4>RESUMEN DE CAJA</h4>
            </td>
        </tr>
    </table>
    <table class="full-width mb-20">
        <tr>
            <td class="pt-3">SUBTOTAL:</td>
            <td class="pt-3">S/ {{ $subtotal }}</td>
        </tr>
        <tr>
            <td>EXONERACIONES:</td>
            <td>S/ {{ $exoneraciones }}</td>
        </tr>
        <tr>
            <td>DEVUELTO:</td>
            <td>S/ {{ $devuelto }}</td>
        </tr>
        <tr>
            <td>TOTAL RECAUDADO:</td>
            <td>S/ {{ $total }}</td>
        </tr>
        <tr>
            <td>Observaciones:
                <br>
                <br>
                <br>
                <br>
            </td>
            <td></td>
        </tr>
    </table>
    <div class="mb-20 mt-20"></div>
    <table class="full-width mt-20">
        <tr>
            <td width="" class="text-center pt-3">
                <p class="desc">.......................................</p>
                <p class="desc">Firma Cajero</p>
            </td>
            <td width="" class="text-center pt-3">
                <p class="desc">.......................................</p>
                <p class="desc">Firma Recepción</p>
            </td>
        </tr>
    </table>
</body>

</html>

<style type="text/css">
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
        font-size: 9px;
    }

    .custom-table tr:nth-child(even) {
        background-color: #f2f2f2;
    }
</style>
