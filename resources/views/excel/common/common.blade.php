<html>
@php
    $headers = [];
    if (isset($resources['headers'])) {
        $headers = $resources['headers'];
    } else {
        $headers = array_keys((array) $resources['records'][0]);
    }
    $records = $resources['records'];
@endphp

<body>
    <table>
        <thead>
            <tr>
                @foreach ($headers as $header)
                    @php
                        $header = needle($header)->text ?? $header;
                    @endphp
                    <th style="font-weight: bold;">{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($records as $record)
                <tr>
                    @foreach ($headers as $header)
                        @php
                            $header = needle($header)->value ?? $header;
                        @endphp
                        <td>{{ needle($record)->{$header} }}</td>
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
