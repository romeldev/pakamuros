<html>

<body>
    <header>
        <table width="100%">
            <tr>
                <td width="20%" rowspan="3">
                    <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 160px; height: 60px;">
                </td>
                <td width="80%" class="title-general text-center">
                    HOSPITAL GENERAL JAÉN
                </td>
                <td width="20%" class="sub-title text-left">
                    EDICION N° 01

                </td>
            </tr>
            <tr>
                <td width="80%" class="text-center" style="font-size: 12px;">
                    REPORTE DE PACIENTES POR INMUNOLOGIA
                </td>
                <td width="20%" class="sub-title text-left">
                </td>
            </tr>
            @if (isset($filtros))
                <tr>
                    <td width="80%" class="text-center">
                        <strong>FILTROS: </strong>{{ str_replace(['"', '{', '}'], '', json_encode($filtros)) }}
                    </td>
                    <td width="20%">
                    </td>
                </tr>
            @endif
        </table>
    </header>
</body>

</html>
