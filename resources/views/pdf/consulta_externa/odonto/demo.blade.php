<html lang="es">

<head>
    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body>
    <div id="app">

        <div>
            <center>
                @php
                    // dd($odontograma);
                @endphp
                @foreach ($odontograma['sup'] as $diente)
                    @include('pdf.consulta_externa.odonto.components.diente', ['diente' => $diente])
                @endforeach
                @foreach ($odontograma['sup_infante'] as $diente)
                    @include('pdf.consulta_externa.odonto.components.diente', ['diente' => $diente])
                @endforeach
                @foreach ($odontograma['inf_infante'] as $diente)
                    @include('pdf.consulta_externa.odonto.components.diente', ['diente' => $diente])
                @endforeach
                @foreach ($odontograma['inf'] as $diente)
                    @include('pdf.consulta_externa.odonto.components.diente', ['diente' => $diente])
                @endforeach
            </center>
        </div>
    </div>
</body>

</html>
