<html>

<body>
<table class="mt-10" style="border: 0px solid #000000!important;" width="100%">
    <thead>
    <tr>
        <th class="text-left">
            <div class="">DIAGNÓSTICOS CIE10:</div>
        </th>
    </tr>
    </thead>

    <tbody>

    <tr>
        <td class="font-size-10" width="100%">
            <?php
                    $diagnosticos = $atencion->CitaDiagMed ?? '';
                    $diagnosticos = str_replace(' (','<br>(', $diagnosticos);
                    $diagnosticoComplementario = explode('¨', $diagnosticos);
                    $diagnosticos = $diagnosticoComplementario[0];
            ?>
            {!! $diagnosticos !!}
        </td>
    </tr>

    @if(count($diagnosticoComplementario) >= 2)
        <tr>
            <td class="border-bottom font-size-10" width="100%">
                <strong>INFORMACIÓN COMPLEMENTARIA DEL DIAGNÓSTICO:</strong> <br>
                {!! $diagnosticoComplementario[1] !!}
            </td>
        </tr>
    @endif


    </tbody>

</table>
</body>

</html>
