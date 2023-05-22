<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css')  }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th colspan="{{count((array) $data['records'][0])}}" style="font-weight: bold;text-align: center;">EXAMENES REGISTRADOS EN EL MES {{$data['str_month']}} DEL PACIENTE {{$data['nombre']}}</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">Analisis</th>
            <th style="font-weight: bold;">Total Previo</th>
            @for ($i = 1; $i < count( (array)$data['records'][0]) -2; $i++)
            <th style="font-weight: bold;">Día {{ $i }}</th>
            @endfor
            <th style="font-weight: bold;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['records'] as $prod)
            <tr>
                @foreach ($prod as $item)
                    <td>{{$item}}</td>
                @endforeach
            </tr>
        @endforeach
        <tr>
            <th colspan="{{count((array) $data['records'][0])}}" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR: {{Auth::user()->Nombres }} {{Auth::user()->ApellidoPaterno }} {{Auth::user()->ApellidoMaterno}} - {{\Carbon\Carbon::now()->format('Y-m-d H:i')}}</th>
        </tr>
    </tbody>
</table>
