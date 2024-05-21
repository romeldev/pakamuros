@extends('layouts.ticket.ticketGenerico')

@section('css')
    <style>
        .style-detalles {
            font-size: 13px;
        }
        th {
            font-size: 11px;
        }
    </style>
@endsection

@section('cuerpo')
    
    <div>
        ID Caja:
        {{ $cabecera['IdGestionCaja'] }}
    </div>
    <div>
        F. Apertura:</p>
        {{ $cabecera['FechaApertura'] }}
    </div>
    <div>
        F. Cierre:
        {{ $cabecera['FechaCierre'] }}
    <div>
        Cajero:
        {{ $cabecera['NombreCajero'] }}
    </div>
    <div>
        TURNO:
        {{ $cabecera['Turno'] }}
    </div>

    @php
        $subtotal = 0;
        $exoneraciones = 0;
        $total = 0;
        $devuelto = 0;
    @endphp
    @foreach ($collection as $keyO => $origen)
        <div style="margin-top: 5px"><strong>{{ $keyO }}</strong></div>
        <div>
            @foreach ($origen as $keyT => $tipo)
                <div style="margin-bottom: 5px"><strong>{{ $keyT }}</strong></div>
                <div>
                    @if ($keyT !== 'N.CREDITO')
                        <table class="no-collapse">
                            <thead>
                                <tr>
                                    <th class="text-left border-bottom border-top">SERIE</th>
                                    <th class="text-center border-bottom border-top">NUMERO</th>
                                    <th class="text-center border-bottom border-top">SUBT.</th>
                                    <th class="text-center border-bottom border-top">EXON.</th>
                                    <th class="text-center border-bottom border-top">TOTAL</th>
                                    <th class="text-center border-bottom border-top">ESTADO</th>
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
                                        <th class="style-detalles text-left">{{ $comprobante->NroSerie }}</th>
                                        <th class="style-detalles text-left">{{ $comprobante->NroDocumento }}</th>
                                        <th class="style-detalles text-left">
                                            {{ number_format($comprobante->SubTotal, 2) }}
                                        </th>
                                        <th class="style-detalles text-left">
                                            {{ number_format($comprobante->Exoneraciones, 2) }}</th>
                                        <th class="style-detalles text-left">
                                            {{ number_format($comprobante->Total, 2) }}
                                        </th>
                                        <th class="style-detalles text-left">{{ $comprobante->DescripcionEstado }}
                                        </th>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <table class="no-collapse">
                            <thead>
                                <tr>
                                    <th class="text-left border-bottom border-top">SERIE</th>
                                    <th class="text-center border-bottom border-top">NUMERO</th>
                                    <th colspan="2" class="text-center border-bottom border-top">DOC.AFEC.</th>
                                    <th class="text-center border-bottom border-top">TOTAL</th>
                                    <th class="text-center border-bottom border-top">TIP.NOTA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tipo as $comprobante)
                                    @php
                                        $subtotal += $comprobante->SubTotal;
                                        $exoneraciones += $comprobante->Exoneraciones;
                                        $total += $comprobante->Total;
                                        $devuelto += (-1)*$comprobante->Total;
                                    @endphp
                                    <tr>
                                        <th class="style-detalles text-left">{{ $comprobante->NroSerie }}</th>
                                        <th class="style-detalles text-left">{{ $comprobante->NroDocumento }}</th>
                                        <th colspan="2" class="style-detalles text-left">
                                            {{ $comprobante->serie_afectado . '-' . $comprobante->correlativo_afectado }}
                                        </th>
                                        <th class="style-detalles text-left">
                                            {{ number_format($comprobante->Total, 2) }}
                                        </th>
                                        <th class="style-detalles text-left">{{ $comprobante->DescripcionEstado }}
                                        </th>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach
    <div>
        <h4>RESUMEN DE CAJA</h4>
    </div>
    <div>
        SUBTOTAL: <span style="float: right;">{{ $subtotal }}</span>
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
        Firma Recepción<
    </div>

@endsection


