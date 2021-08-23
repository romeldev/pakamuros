<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css')  }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th colspan="{{count((array) $produccion[0])}}" style="font-weight: bold;text-align: center;">PRODUCCIÓN DEL ÁREA DE {{ $area }} MES {{$fecha->month}} DEL AÑO {{$fecha->year}}</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">Estado</th>
            <th style="font-weight: bold;">Analisis</th>
            @for ($i = 1; $i < count( (array)$produccion[0]) -2; $i++)
            <th style="font-weight: bold;">Día {{ $i }}</th>
            @endfor
            <th style="font-weight: bold;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($produccion as $prod)
            <tr>
                @foreach ($prod as $item)
                    <td>{{$item}}</td>
                @endforeach
            </tr>
        @endforeach
        <tr>
            <th colspan="{{count((array) $produccion[0])}}" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR: {{Auth::user()->Nombres }} {{Auth::user()->ApellidoPaterno }} {{Auth::user()->ApellidoMaterno}} - {{\Carbon\Carbon::now()->format('Y-m-d H:i')}}</th>
        </tr>
    </tbody>
</table>
