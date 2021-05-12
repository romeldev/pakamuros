<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css')  }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <td colspan="31">{{ $area }}</td>
        </tr>
        <tr>
            <th>Analisis</th>
            @foreach ($produccion as $day => $prod)
                <th>{{ $day }}</th>
            @endforeach
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($produccion as $day => $prod)
            <tr>
                <td>{{ $day }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
