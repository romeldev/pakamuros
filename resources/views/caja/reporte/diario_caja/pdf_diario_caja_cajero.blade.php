<html>

<head>
</head>


<body>
    @php
        $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
        $getValue = function($codigo) use($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };

        $nombre =  $getValue('NOMBRE');
        $ruc =  $getValue('RUC_EESS');
        $direccion =  $getValue('DIRECCION');
        $telefono =  $getValue('TELEFONO');

        $logoHospital = logoHospital('base64');
    @endphp
    <table class="full-width">
        <tr>
            <td class="text-center">
                <br>
                <h4>{{ $nombre }}</h4>
            </td>
        </tr>
        <tr>
            <td class="text-center">
                <h5>REPORTE DE CAJA DIARIO</h5>
            </td>
        </tr>
    </table>
    <table class="full-width">
        <tr>
            <td width="" class="pt-3">
                <p class="desc">ID. CAJA:</p>
            </td>
            <td width="" class="pt-3">
                <p class="desc">{{ $cabecera['IdGestionCaja'] }}</p>
            </td>
        </tr>

        <tr>
            <td>
                <p class="desc">F. APERTURA:</p>
            </td>
            <td>
                <p class="desc">{{ $cabecera['FechaApertura'] }}</p>
            </td>
        </tr>

        <tr>
            <td>
                <p class="desc">F. CIERRE:</p>
            </td>
            <td>
                <p class="desc">{{ $cabecera['FechaCierre'] }}</p>
            </td>
        </tr>

        <tr>
            <td class="align-top">
                <p class="desc">CAJERO:</p>
            </td>
            <td>
                <p class="desc">{{ $cabecera['NombreCajero'] }}</p>
            </td>
        </tr>
        <tr>
            <td>
                <p class="desc">TURNO:</p>
            </td>
            <td>
                <p class="desc">{{ $cabecera['Turno'] }}</p>
            </td>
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
    @foreach ($collection as $keyO => $origen)
        <div class="sub-title" style="text-align: left">{{ $keyO }}</div>
        <div>
            @foreach ($origen as $keyT => $tipo)
                @php
                    // Subtotal grupal
                    $subTotalGrupal = 0;
                    $exoneracionGrupal = 0;
                    $totalGrupal = 0;
                @endphp
                <div class="sub-title" style="text-align: left">----------→ {{ strtoupper($keyT) }}</div>
                <div>
                    @if ($keyT !== 'N.CREDITO')
                        <table class="full-width mt-10 mb-10">
                            <thead class="">
                                <tr>
                                    <th class="border-top-bottom desc-9 text-left">SERIE</th>
                                    <th class="border-top-bottom desc-9 text-left">NUMERO</th>
                                    <th class="border-top-bottom desc-9 text-left">PAC / RAZÓN SOCIAL</th>
                                    <th class="border-top-bottom desc-9 text-left">SUBT.</th>
                                    <th class="border-top-bottom desc-9 text-left">EXON.</th>
                                    <th class="border-top-bottom desc-9 text-left">TOTAL</th>
                                    <th class="border-top-bottom desc-9 text-left">ESTADO</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tipo as $comprobante)
                                    @php
                                        $subTotalGrupal += $comprobante->SubTotal;
                                        $exoneracionGrupal += $comprobante->Exoneraciones;
                                        $totalGrupal += $comprobante->Total;

                                        $subtotal += $comprobante->SubTotal;
                                        $exoneraciones += $comprobante->Exoneraciones;
                                        $total += $comprobante->Total;
                                    @endphp
                                    <tr>
                                        <th class="desc-9 text-left font-none">{{ $comprobante->NroSerie }}</th>
                                        <th class="desc-9 text-left font-none">{{ $comprobante->NroDocumento }}</th>
                                        <th class="desc-9 text-left font-none">{{ $comprobante->RazonSocial }}</th>
                                        <th class="desc-9 text-left font-none">
                                            {{ number_format($comprobante->SubTotal, 2) }}
                                        </th>
                                        <th class="desc-9 text-left font-none">
                                            {{ number_format($comprobante->Exoneraciones, 2) }}</th>
                                        <th class="desc-9 text-left font-none">
                                            {{ number_format($comprobante->Total, 2) }}
                                        </th>
                                        <th class="desc-9 text-left font-none">{{ $comprobante->DescripcionEstado }}
                                        </th>
                                    </tr>
                                @endforeach
                                <tr class="bg bg-grey">
                                    <th colspan="3" class="desc-9 text-right font-none">RESUMEN → &nbsp; &nbsp;</th>
                                    <th class="desc-9 text-left font-none">{{ number_format($subTotalGrupal, 2) }}</th>
                                    <th class="desc-9 text-left font-none">{{ number_format($exoneracionGrupal, 2) }}
                                    </th>
                                    <th class="desc-9 text-left font-none">{{ number_format($totalGrupal, 2) }}</th>
                                    <th class="desc-9 text-left font-none"></th>
                                </tr>
                            </tbody>
                        </table>
                    @else
                        <table class="full-width mt-10 mb-10">
                            <thead class="">
                                <tr>
                                    <th class="border-top-bottom desc-9 text-left">SERIE</th>
                                    <th class="border-top-bottom desc-9 text-left">NUMERO</th>
                                    <th colspan="2" class="border-top-bottom desc-9 text-left">DOC.AFEC.</th>
                                    <th class="border-top-bottom desc-9 text-left">TOTAL</th>
                                    <th class="border-top-bottom desc-9 text-left">TIP.NOTA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tipo as $comprobante)
                                    @php
                                        $subtotal += $comprobante->SubTotal;
                                        $exoneraciones += $comprobante->Exoneraciones;
                                        $total += $comprobante->Total;
                                        $devuelto += -1 * $comprobante->Total;
                                    @endphp
                                    <tr>
                                        <th class="desc-9 text-left font-none">{{ $comprobante->NroSerie }}</th>
                                        <th class="desc-9 text-left font-none">{{ $comprobante->NroDocumento }}</th>
                                        <th colspan="2" class="desc-9 text-left font-none">
                                            {{ $comprobante->serie_afectado . '-' . $comprobante->correlativo_afectado }}
                                        </th>
                                        <th class="desc-9 text-left font-none">
                                            {{ number_format($comprobante->Total, 2) }}
                                        </th>
                                        <th class="desc-9 text-left font-none">{{ $comprobante->DescripcionEstado }}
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

    @if (count($productosColeccion) > 0)
        <hr style="margin-bottom: 0px;">
        <h4 style="margin: 0px;"><strong>REPORTE DETALLADO POR PRODUCTOS</strong></h4>
        <hr style="margin: 0px;">
        @foreach ($productosColeccion as $clave => $contenido)
            @php
                // Subtotal grupal
                $subTotalGrupal = 0;
                $exoneracionGrupal_a = 0;
            @endphp
            <div class="sub-title" style="text-align: left">{{ $clave }}</div>
            <table class="full-width mt-10 mb-10">
                <thead class="">
                    <tr>
                        <th class="border-top-bottom desc-9 text-left" width="60px">CÓDIGO</th>
                        <th class="border-top-bottom desc-9 text-left" width="480px">NOMBRE</th>
                        <th class="border-top-bottom desc-9 text-left" width="80px">CANTIDAD</th>
                        <th class="border-top-bottom desc-9 text-left" width="80px">P. UNIT.</th>
                        {{-- <th class="border-top-bottom desc-9 text-left" width="80px">EXON.</th> --}}
                        <th class="border-top-bottom desc-9 text-left" width="80px">SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contenido as $contenidoFila)
                        @php
                            $subTotalFila = $contenidoFila->Cantidad * $contenidoFila->PrecioUnitario;
                            // $subTotalFila -= $contenidoFila->Exoneraciones;
                            $exoneracionGrupal_a += $contenidoFila->Exoneraciones;
                            $subTotalGrupal += $subTotalFila;
                        @endphp
                        <tr>
                            <th class="desc-9 text-left font-none">{{ $contenidoFila->Codigo }}</th>
                            <th class="desc-9 text-left font-none">{{ $contenidoFila->NombreProducto }}</th>
                            <th class="desc-9 text-left font-none">{{ number_format($contenidoFila->Cantidad, 2) }}
                            </th>
                            <th class="desc-9 text-left font-none">
                                {{ number_format($contenidoFila->PrecioUnitario, 2) }}
                            </th>
                            {{-- <th class="desc-9 text-left font-none">
                                {{ number_format( $contenidoFila->Exoneraciones, 2) }}
                            </th> --}}
                            <th class="desc-9 text-left font-none">
                                {{ number_format( $subTotalFila, 2) }}</th>
                        </tr>
                    @endforeach
                    <tr class="bg bg-grey">
                        <th colspan="4" class="desc-9 text-right font-none">RESUMEN → &nbsp; &nbsp;</th>
                        {{-- <th class="desc-9 text-left font-none">{{ number_format($exoneracionGrupal_a, 2) }}</th> --}}
                        <th class="desc-9 text-left font-none">{{ number_format($subTotalGrupal, 2) }}</th>
                    </tr>
                </tbody>
            </table>
        @endforeach





    @endif

    <table class="full-width">
        <tr>
            <td class="text-left">
                <h4>RESUMEN DE CAJA</h4>
            </td>
        </tr>
        ¿
    </table>
    <table class="full-width mb-20">
        <tr>
            <td width="" class="pt-3">
                <p class="desc">SUBTOTAL:</p>
            </td>
            <td width="" class="pt-3">
                <p class="desc">S/ {{ $subtotal }}</p>
            </td>
        </tr>

        <tr>
            <td>
                <p class="desc">EXONERACIONES:</p>
            </td>
            <td>
                <p class="desc">S/ {{ $exoneraciones }}</p>
            </td>
        </tr>
        <tr>
            <td>
                <p class="desc">DEVUELTO:</p>
            </td>
            <td>
                <p class="desc">S/ {{ $devuelto }}</p>
            </td>
        </tr>

        <tr>
            <td>
                <p class="desc">TOTAL RECAUDADO:</p>
            </td>
            <td>
                <p class="desc">S/ {{ $total }}</p>
            </td>
        </tr>

        <tr>
            <td>
                <p class="desc">Observaciones:
                    <br>
                    <br>
                    <br>
                    <br>
                </p>
            </td>
            <td>
                <p class="desc"></p>
            </td>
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

    <htmlpagefooter name="page-footer">
        <div class="detalles-border-less">
            <div class="row">
                <div class="col-6" style="float: left;">
                    Generado por:
                    {{ Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno }}
                </div>
                <div class="col-6" style="float: left;">
                    Fecha y hora de impresion: {{ date('d-m-Y h:i A') }}
                </div>
            </div>
        </div>
        <div>
            Página {PAGENO} de {nbpg}
        </div>
    </htmlpagefooter>

</body>

</html>
