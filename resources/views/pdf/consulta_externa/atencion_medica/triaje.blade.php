<html>

<body>
<table class="mt-10" style="border: 1px solid #000000!important;" width="100%">
    <thead>
    <tr width='100%'>
        <th colspan="4" width="100%" class="text-center">
            <div class="">SIGNOS VITALES</div>
        </th>
    </tr>
    </thead>

    <tbody>
    <tr>
        <td class="text-center border-box">
            Presión
        </td>
        <td class="text-center border-box">
            {{ $atencion->TriajePresion }} (Sistólica / Diastólica)
        </td>
        <td class="text-center border-box">
            Temperatura
        </td>
        <td class="text-center border-box">
            {{ $atencion->TriajeTemperatura }} °C
        </td>
    </tr>

    <tr>
        <td class="text-center border-box">
            Peso
        </td>
        <td class="text-center border-box">
            {{ $atencion->TriajePeso }} Kg
        </td>
        <td class="text-center border-box">
            Talla
        </td>
        <td class="text-center border-box">
            {{ $atencion->TriajeTalla }} cm
        </td>
    </tr>

    <tr>
        <td class="text-center border-box">
            Frec. Respiratoria
        </td>
        <td class="text-center border-box">
            {{ $atencion->TriajeFrecRespiratoria }}
        </td>
        <td class="text-center border-box">
            Frec. Cardiaca
        </td>
        <td class="text-center border-box">
            {{ $atencion->TriajeFrecCardiaca }}
        </td>
    </tr>

    </tbody>

</table>
</body>

</html>
