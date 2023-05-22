<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css')  }}" rel="stylesheet">
<table border="1px">
    <thead>
        <tr>
            <th colspan="{{ 51 }}" style="font-weight: bold;text-align: center;">ICI/IDI MENSUAL DEL PERIODO (YYYMM): {{ $periodo }}</th>
        </tr>
        <tr>
            <th colspan="{{ 51 }}" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR: {{Auth::user()->Nombres }} {{Auth::user()->ApellidoPaterno }} {{Auth::user()->ApellidoMaterno}} ::: {{\Carbon\Carbon::now()->format('d-m-Y H:i')}}</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">CODIGO_EJE</th>
            <th style="font-weight: bold;">CODIGO_PRE</th>
            <th style="font-weight: bold;">TIPSUM</th>
            <th style="font-weight: bold;">ANNOMES</th>
            <th style="font-weight: bold;">CODIGO_MED</th>
            <th style="font-weight: bold;">PRODUCTO</th>
            <th style="font-weight: bold;">SALDO</th>
            <th style="font-weight: bold;">PRECIO</th>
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
            <th style="font-weight: bold;">TRANSF</th>
            <th style="font-weight: bold;">VENTAINST</th>
            <th style="font-weight: bold;">DEV_VEN</th>
            <th style="font-weight: bold;">DEV_MERMA</th>
            <th style="font-weight: bold;">OTRAS_SAL</th>
            <th style="font-weight: bold;">STOCK_FIN</th>
            <th style="font-weight: bold;">STOCK_FIN1</th>
            <th style="font-weight: bold;">REQ</th>
            <th style="font-weight: bold;">TOTAL</th>
            <th style="font-weight: bold;">FEC_EXP</th>
            <th style="font-weight: bold;">DO_SALDO</th>
            <th style="font-weight: bold;">DO_INGRE</th>
            <th style="font-weight: bold;">DO_CON</th>
            <th style="font-weight: bold;">DO_OTR</th>
            <th style="font-weight: bold;">DO_TOT</th>
            <th style="font-weight: bold;">DO_STK</th>
            <th style="font-weight: bold;">DO_FECEXP</th>
            <th style="font-weight: bold;">FECHA_GENERACION</th>
            <th style="font-weight: bold;">USUARIO</th>
            <th style="font-weight: bold;">INDIPROC</th>
            <th style="font-weight: bold;">SIT</th>
            <th style="font-weight: bold;">INDISIGA</th>
            <th style="font-weight: bold;">DSTKCERO</th>
            <th style="font-weight: bold;">MPTOREPO</th>
            <th style="font-weight: bold;">IDPRODUCTO</th>
            <th style="font-weight: bold;">INCONSISTENCIA</th>
            <th style="font-weight: bold;">CORREGIDO</th>
            <th style="font-weight: bold;">OBS</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($detalles as $detalle)
            <tr>
                <td>{{ $detalle->codigo_eje }}</td>
                <td>{{ $detalle->codigo_pre }}</td>
                <td>{{ $detalle->tipsum }}</td>
                <td>{{ $detalle->annomes }}</td>
                <td>{{ $detalle->codigo_med }}</td>
                <td>{{ $detalle->producto }}</td>
                <td>{{ $detalle->saldo }}</td>
                <td>{{ $detalle->precio }}</td>
                <td>{{ $detalle->ingre }}</td>
                <td>{{ $detalle->reingre }}</td>
                <td>{{ $detalle->venta }}</td>
                <td>{{ $detalle->sis }}</td>
                <td>{{ $detalle->intersan }}</td>
                <td>{{ $detalle->fac_perd }}</td>
                <td>{{ $detalle->defnac }}</td>
                <td>{{ $detalle->exo }}</td>
                <td>{{ $detalle->soat }}</td>
                <td>{{ $detalle->credhosp }}</td>
                <td>{{ $detalle->otr_conv }}</td>
                <td>{{ $detalle->devol }}</td>
                <td>{{ $detalle->vencido }}</td>
                <td>{{ $detalle->merma }}</td>
                <td>{{ $detalle->distri }}</td>
                <td>{{ $detalle->transf }}</td>
                <td>{{ $detalle->ventainst }}</td>
                <td>{{ $detalle->dev_ven }}</td>
                <td>{{ $detalle->dev_merma }}</td>
                <td>{{ $detalle->otras_sal }}</td>
                <td>{{ $detalle->stock_fin }}</td>
                <td>{{ $detalle->stock_fin1 }}</td>
                <td>{{ $detalle->req }}</td>
                <td>{{ $detalle->total }}</td>
                <td>{{ $detalle->fec_exp }}</td>
                <td>{{ $detalle->do_saldo }}</td>
                <td>{{ $detalle->do_ingre }}</td>
                <td>{{ $detalle->do_con }}</td>
                <td>{{ $detalle->do_otr }}</td>
                <td>{{ $detalle->do_tot }}</td>
                <td>{{ $detalle->do_stk }}</td>
                <td>{{ $detalle->do_fecexp }}</td>
                <td>{{ $detalle->fecha }}</td>
                <td>{{ $detalle->usuario }}</td>
                <td>{{ $detalle->indiproc }}</td>
                <td>{{ $detalle->sit }}</td>
                <td>{{ $detalle->indisiga }}</td>
                <td>{{ $detalle->dstkcero }}</td>
                <td>{{ $detalle->mptorepo }}</td>
                <td>{{ $detalle->idproducto }}</td>
                <td>{{ $detalle->inconsistencia }}</td>
                <td>{{ $detalle->corregido }}</td>
                <td>{{ $detalle->obs }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
