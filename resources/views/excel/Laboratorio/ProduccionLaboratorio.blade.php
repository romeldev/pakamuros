<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th colspan="{{ count((array) $produccion[0]) }}" style="font-weight: bold;text-align: center;">PRODUCCIÓN
                DEL ÁREA DE {{ $area }} MES {{ $fecha->month }} DEL AÑO {{ $fecha->year }}</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">Codigo</th>
            <th style="font-weight: bold;">Examen</th>
            <th style="font-weight: bold;">Saldo Previo</th>
            @for ($i = 1; $i < count((array) $produccion[0]) - 5; $i++)
                <th style="font-weight: bold;">Día {{ $i }}</th>
            @endfor
            <th style="font-weight: bold;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($produccion as $prod)
            <tr>
                <td>{{ $prod->codigo }}</td>
                <td>{{ $prod->Descripcion }}</td>
                <td>{{ $prod->saldo_previo }}</td>
                @for ($i = 1; $i < count((array) $prod) - 5; $i++)
                    <td>{{ $prod->$i }}</td>
                @endfor
                <td>{{ $prod->total }}</td>
            </tr>
        @endforeach
        <tr>
            <th colspan="{{ count((array) $produccion[0]) }}" style="font-weight: bold;text-align: center;">REPORTE
                GENERADO POR: {{ Auth::user()->Nombres }} {{ Auth::user()->ApellidoPaterno }}
                {{ Auth::user()->ApellidoMaterno }} - {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</th>
        </tr>
    </tbody>
</table>
