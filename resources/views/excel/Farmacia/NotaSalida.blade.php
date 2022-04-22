<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table border="1px">
    <thead>
        <tr>
            <th colspan="{{ 8 }}" style="font-weight: bold;text-align: center;">
                NOTA DE SALIDA DEL PERIODO: {{ $filters->periodo->start . ' AL ' . $filters->periodo->end }}
            </th>
        </tr>
        <tr>
            <th colspan="{{ 8 }}" style="font-weight: bold;text-align: center;">
                REPORTE GENERADO POR: {{ Auth::user()->Nombres }} {{ Auth::user()->ApellidoPaterno }}
                {{ Auth::user()->ApellidoMaterno }} ::: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}
            </th>
        </tr>
        <tr>
            <th style="font-weight: bold;">Nota Salida</th>
            <th style="font-weight: bold;">Tipo</th>
            <th style="font-weight: bold;">Doc.Tipo</th>
            <th style="font-weight: bold;">Doc.Numero</th>
            <th style="font-weight: bold;">Fecha</th>
            <th style="font-weight: bold;">Estado</th>
            <th style="font-weight: bold;">Concepto</th>
            <th style="font-weight: bold;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($records as $record)
            <tr>
                <td>{{ $record->MovNumero }}</td>
                <td>{{ $record->MovTipo }}</td>
                <td>{{ $record->Abreviatura }}</td>
                <td>{{  "'".strval($record->DocumentoNumero) }}</td>
                <td>{{ $record->fechaCreacion }}</td>
                <td>{{ $record->Estado }}</td>
                <td>{{ $record->Concepto }}</td>
                <td>{{ $record->Total }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
