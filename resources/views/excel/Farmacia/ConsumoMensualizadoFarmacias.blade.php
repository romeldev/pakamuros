<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css')  }}" rel="stylesheet">
<table border="1px">
    <thead>
        <tr>
            <th colspan="{{ 5 }}" style="font-weight: bold;text-align: center;">CONSUMO MENSUALIZADO DE FARMACIAS DEL PERIODO: {{ $periodo }}</th>
        </tr>
        <tr>
            <th colspan="{{ 5 }}" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR: {{Auth::user()->Nombres }} {{Auth::user()->ApellidoPaterno }} {{Auth::user()->ApellidoMaterno}} ::: {{\Carbon\Carbon::now()->format('d-m-Y H:i')}}</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">CÓDIGO</th>
            <th style="font-weight: bold;">NOMBRE</th>
            <th style="font-weight: bold;">CONSUMO</th>
            <th style="font-weight: bold;">MES</th>
            <th style="font-weight: bold;">ANIO</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($detalles as $detalle)
            <tr>
                <td>{{ $detalle->Codigo }}</td>
                <td>{{ $detalle->Nombre }}</td>
                <td>{{ $detalle->Consumo }}</td>
                <td>{{ $detalle->Mes }}</td>
                <td>{{ $detalle->ANIO }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
