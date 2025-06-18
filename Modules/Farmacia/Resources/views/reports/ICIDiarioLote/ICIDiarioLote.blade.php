<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css')  }}" rel="stylesheet">
<table border="1px">
    <thead>
        <tr>
            <th colspan="{{ 40 }}" style="font-weight: bold;text-align: center;">ICI DIARIO DEL PERIODO (YYYMMDD): {{ $periodo }}</th>
        </tr>
        <tr>
            <th colspan="{{ 40 }}" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR: {{Auth::user()->Nombres }} {{Auth::user()->ApellidoPaterno }} {{Auth::user()->ApellidoMaterno}} ::: {{\Carbon\Carbon::now()->format('d-m-Y H:i')}}</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">CODIGO_EJE</th>
            <th style="font-weight: bold;">CODIGO_PRE</th>
            <th style="font-weight: bold;">TIPSUM</th>
            <th style="font-weight: bold;">PERIODO</th>
            <th style="font-weight: bold;">CODIGO_MED</th>
            <th style="font-weight: bold;">PRODUCTO</th>
            <th style="font-weight: bold;">REG.SANITARIO</th>
            <th style="font-weight: bold;">LOTE</th>
            <th style="font-weight: bold;">PRECIO_ADQUISICION</th>
            <th style="font-weight: bold;">PRECIO_OPERACION</th>
            <th style="font-weight: bold;">SALDO</th>
            <th style="font-weight: bold;">INGRE</th>
            <th style="font-weight: bold;">REINGRE</th>
            <th style="font-weight: bold;">VENTA</th>
            <th style="font-weight: bold;">SIS</th>
            <th style="font-weight: bold;">INTERSAN</th>
            <th style="font-weight: bold;">FAC_PERD</th>
            <th style="font-weight: bold;">DEFNAC</th>
            <th style="font-weight: bold;">EXO</th>
            <th style="font-weight: bold;">SOAT</th>
            <th style="font-weight: bold;">CREDHOSP</th>
            <th style="font-weight: bold;">OTR_CONV</th>
            <th style="font-weight: bold;">DEVOL</th>
            <th style="font-weight: bold;">VENCIDO</th>
            <th style="font-weight: bold;">MERMA</th>
            <th style="font-weight: bold;">DISTRI</th>
            <th style="font-weight: bold;">VENTAINST</th>
            <th style="font-weight: bold;">DEV_VEN</th>
            <th style="font-weight: bold;">DEV_MERMA</th>
            <th style="font-weight: bold;">OTRAS_SAL</th>
            <th style="font-weight: bold;">TOTAL</th>
            <th style="font-weight: bold;">STOCK_FIN</th>
            <th style="font-weight: bold;">FEC_EXP</th>
            <th style="font-weight: bold;">REQUERIMIENTO</th>
            <th style="font-weight: bold;">DO_SALDO</th>
            <th style="font-weight: bold;">DO_INGRE</th>
            <th style="font-weight: bold;">DO_CON</th>
            <th style="font-weight: bold;">DO_OTR</th>
            <th style="font-weight: bold;">DO_TOT</th>
            <th style="font-weight: bold;">DO_STK</th>
            <th style="font-weight: bold;">DO_FECEXP</th>
            <th style="font-weight: bold;">CORREGIDO</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($detalles as $detalle)
            <tr>
                <td>{{ $detalle->CodigoEje }}</td>
                <td>{{ $detalle->CodigoPre }}</td>
                <td>{{ $detalle->TipoSum }}</td>
                <td>{{ $detalle->Periodo }}</td>
                <td>{{ $detalle->CodigoMed }}</td>
                <td>{{ $detalle->Item->Nombre }}</td>
                <td>{{ $detalle->RegistroSanitario }}</td>
                <td>{{ $detalle->Lote }}</td>
                <td>{{ $detalle->PrecioAdquisicion }}</td>
                <td>{{ $detalle->PrecioOperacion }}</td>
                <td>{{ $detalle->Saldo }}</td>
                <td>{{ $detalle->Ingreso }}</td>
                <td>{{ $detalle->Reingreso }}</td>
                <td>{{ $detalle->Venta }}</td>
                <td>{{ $detalle->Sis }}</td>
                <td>{{ $detalle->InterSanitaria }}</td>
                <td>{{ $detalle->FacPerdida }}</td>
                <td>{{ $detalle->DefNacional }}</td>
                <td>{{ $detalle->Exoneraciones }}</td>
                <td>{{ $detalle->Soat }}</td>
                <td>{{ $detalle->CredHosp }}</td>
                <td>{{ $detalle->OtroConvenio }}</td>
                <td>{{ $detalle->DevStock }}</td>
                <td>{{ $detalle->Vencido }}</td>
                <td>{{ $detalle->Merma }}</td>
                <td>{{ $detalle->Distribucion }}</td>
                <td>{{ $detalle->VentaInst }}</td>
                <td>{{ $detalle->DevVencido }}</td>
                <td>{{ $detalle->DevMerma }}</td>
                <td>{{ $detalle->OtrasSalidas }}</td>
                <td>{{ $detalle->TotalSalidas }}</td>
                <td>{{ $detalle->StockFin }}</td>
                <td>{{ $detalle->FecExp }}</td>
                <td>{{ $detalle->Requerimiento }}</td>
                <td>{{ $detalle->DoSaldo }}</td>
                <td>{{ $detalle->DoIngreso }}</td>
                <td>0</td>
                <td>{{ $detalle->DoOtraSalida }}</td>
                <td>{{ $detalle->DoTotalSalida }}</td>
                <td>{{ $detalle->DoStockFin }}</td>
                <td>{{ $detalle->DoFecExp }}</td>
                <td>{{ $detalle->Corregido }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
