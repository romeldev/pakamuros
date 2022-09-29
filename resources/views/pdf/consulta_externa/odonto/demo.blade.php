<html lang="es">

<head>
    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
@php
$dientesIniciales = $evaluacion['dientesIniciales'];
//dd($dientesIniciales, $odontograma);
@endphp

<body>
    <div id="app">
        <div>
            <table width="100%">
                <tr>
                    <td class="pr-2">
                        @include('pdf.consulta_externa.odonto.components.odontograma', [
                            'odontograma' => $odontograma,
                            'dientes' => $dientesIniciales,
                        ])
                    </td>
                    <td class="px-2">
                        @include('pdf.consulta_externa.odonto.components.odontograma', [
                            'odontograma' => $odontograma,
                            'dientes' => $dientesIniciales,
                        ])
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>
<style>
    body {
        background-color: white !important;
    }

    .odonto-row {
        display: -webkit-inline-box;
        /* wkhtmltopdf uses this one */
        display: flex;
        -webkit-box-pack: center;
        /* wkhtmltopdf uses this one */
        justify-content: center;
    }

    .odonto-row>div {
        -webkit-box-flex: 1;
        -webkit-flex: 1;
        flex: 1;
    }

    .odonto-row>div:last-child {
        margin-right: 0;
    }

    svg {
        width: 40;
        height: 100;
    }
</style>
