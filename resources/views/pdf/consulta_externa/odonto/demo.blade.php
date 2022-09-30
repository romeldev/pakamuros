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

    .odonto-col {
        display: -webkit-inline-box;
        /* wkhtmltopdf uses this one */
        display: flex;
        -webkit-box-orient: vertical;
        -webkit-box-direction: normal;
        -webkit-flex-direction: column;
        flex-direction: column;
        -webkit-box-pack: center;
        /* wkhtmltopdf uses this one */
        justify-content: center;
    }

    /*ALIGNT CHILDS TO END*/
    .odonto-col-end {
        /* wkhtmltopdf uses this one */
        display: -webkit-inline-box !important;
        display: flex !important;
        -webkit-box-orient: vertical !important;
        -webkit-flex-direction: column !important;
        flex-direction: column !important;
        /* wkhtmltopdf uses this one */
        -webkit-box-pack: justify !important;
        justify-content: flex-end !important;
    }


    .odonto-col-end>div {
        margin-bottom: 0 !important;
        -webkit-align-self: flex-end !important;
        align-self: flex-end;
        -webkit-justify-content: space-between;
        justify-content: space-between;
    }

    .odonto-col>div:last-child {
        margin-bottom: 0 !important;
        -webkit-align-self: flex-end;
        align-self: flex-end;
        -webkit-justify-content: space-between;
        justify-content: space-between;
    }


    /*
    .diente-with {
        width: 50px;
        height: 50px;
        border: 1px solid black;
        margin: 2px;
        padding: 2px;
        text-align: center;
        vertical-align: middle;
        line-height: 50px;
    }*/

    svg {
        width: 40;
        height: 100;
    }
</style>
