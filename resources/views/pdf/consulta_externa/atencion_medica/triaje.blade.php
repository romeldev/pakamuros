<html>

<body>
<table class="" style="" width="100%">
    <thead>
    <tr width='100%' class="border-bottom">
        <th colspan="4" width="100%" class="text-left">
            <div class="">SIGNOS VITALES: </div>
        </th>
    </tr>
    </thead>

    <tbody>
    <tr>
        <td class="text-left border-bottom font-size-10" width="15%">
            Presión:
        </td>
        <td class="text-left border-bottom font-size-10" width="35%">
            {{ $atencion->TriajePresion }} (Sistólica / Diastólica)
        </td>
        <td class="text-left border-bottom font-size-10" width="15%">
            Temperatura:
        </td>
        <td class="text-left border-bottom font-size-10" width="35%">
            {{ $atencion->TriajeTemperatura }} °C
        </td>
    </tr>

    <tr>
        <td class="text-left border-bottom font-size-10">
            Peso:
        </td>
        <td class="text-left border-bottom font-size-10">
            {{ $atencion->TriajePeso }} Kg
        </td>
        <td class="text-left border-bottom font-size-10">
            Talla:
        </td>
        <td class="text-left border-bottom font-size-10">
            {{ $atencion->TriajeTalla }} cm
        </td>
    </tr>

    <tr>
        <td class="text-left border-bottom font-size-10">
            Frec. Respiratoria:
        </td>
        <td class="text-left border-bottom font-size-10">
            {{ $atencion->TriajeFrecRespiratoria }}
        </td>
        <td class="text-left border-bottom font-size-10">
            Frec. Cardiaca:
        </td>
        <td class="text-left border-bottom font-size-10">
            {{ $atencion->TriajeFrecCardiaca }}
        </td>
    </tr>

    </tbody>

</table>
</body>

</html>
