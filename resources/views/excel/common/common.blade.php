<html>
@php
$headers = $resources['headers'];
$records = $resources['records'];
@endphp

<body>
    <table>
        <thead>
            <tr>
                @foreach ($headers as $header)
                    <th style="font-weight: bold;">{{ needle($header)->text }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($records as $record)
                <tr>
                    @foreach ($headers as $header)
                        <td>{{ needle($record)->{needle($header)->value} }}</td>
                    @endforeach
                </tr>
            @endforeach
            <tr>
                <th colspan="4" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR:
                    {{ Auth::user()->Nombres }} {{ Auth::user()->ApellidoPaterno }}
                    {{ Auth::user()->ApellidoMaterno }} - {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</th>
            </tr>
        </tbody>
    </table>

</body>
