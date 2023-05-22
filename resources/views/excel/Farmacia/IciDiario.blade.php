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
                <td>{{ $detalle->CODIGO_EJE }}</td>
                <td>{{ $detalle->CODIGO_PRE }}</td>
                <td>{{ $detalle->TIPSUM }}</td>
                <td>{{ $detalle->PERIODO }}</td>
                <td>{{ $detalle->CODIGO_MED }}</td>
                <td>{{ $detalle->producto }}</td>
                <td>{{ $detalle->PRECIO_ADQUISICION }}</td>
                <td>{{ $detalle->PRECIO_OPERACION }}</td>
                <td>{{ $detalle->SALDO }}</td>
                <td>{{ $detalle->INGRE }}</td>
                <td>{{ $detalle->REINGRE }}</td>
                <td>{{ $detalle->VENTA }}</td>
                <td>{{ $detalle->SIS }}</td>
                <td>{{ $detalle->INTERSAN }}</td>
                <td>{{ $detalle->FAC_PERD }}</td>
                <td>{{ $detalle->DEFNAC }}</td>
                <td>{{ $detalle->EXO }}</td>
                <td>{{ $detalle->SOAT }}</td>
                <td>{{ $detalle->CREDHOSP }}</td>
                <td>{{ $detalle->OTR_CONV }}</td>
                <td>{{ $detalle->DEVOL }}</td>
                <td>{{ $detalle->VENCIDO }}</td>
                <td>{{ $detalle->MERMA }}</td>
                <td>{{ $detalle->DISTRI }}</td>
                <td>{{ $detalle->VENTAINST }}</td>
                <td>{{ $detalle->DEV_VEN }}</td>
                <td>{{ $detalle->DEV_MERMA }}</td>
                <td>{{ $detalle->OTRAS_SAL }}</td>
                <td>{{ $detalle->TOTAL }}</td>
                <td>{{ $detalle->STOCK_FIN }}</td>
                <td>{{ $detalle->FEC_EXP }}</td>
                <td>{{ $detalle->REQUERIMIENTO }}</td>
                <td>{{ $detalle->DO_SALDO }}</td>
                <td>{{ $detalle->DO_INGRE }}</td>
                <td>{{ $detalle->DO_CON }}</td>
                <td>{{ $detalle->DO_OTR }}</td>
                <td>{{ $detalle->DO_TOT }}</td>
                <td>{{ $detalle->DO_STK }}</td>
                <td>{{ $detalle->DO_FECEXP }}</td>
                <td>{{ $detalle->CORREGIDO }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
