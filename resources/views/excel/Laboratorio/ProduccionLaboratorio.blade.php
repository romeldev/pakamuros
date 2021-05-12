<table>
    {{ HTML::style('css/style_pdf_print.css') }}
    <thead>
        <tr rowspan="31">{{$area}}</tr>
    <tr>
        <th>Analisis</th>
        @foreach ($produccion as $day=>$prod)
        <th>{{$day}}</th>
        @endforeach
    </tr>
    </thead>
    <tbody>
        <tr>
            <td>prueba</td>
        </tr>
        @foreach ($produccion as $day=>$prod)
        <tr>
            <td>{{$day}}</td>
        </tr>
        @endforeach
    </tbody>
</table>
