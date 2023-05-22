<html>

<body>
<table class="mt-10" style="border: 0px solid #000000!important;" width="100%">
    <thead>
    <tr width='100%'>
        <th colspan="4" width="100%" class="text-left">
            <div class="">ANTECEDENTES: </div>
        </th>
    </tr>
    </thead>

    <tbody>

    @if(!is_null($atencion->antecedQuirurgico) || !is_null($atencion->antecedAlergico))
        <tr>
            <td class="border-bottom font-size-10" width="10%">
                Quirúrgicos:
            </td>
            <td class="border-bottom font-size-10" width="40%">
                {!! nl2br($atencion->antecedQuirurgico) !!}
            </td>
            <td class="border-bottom font-size-10" width="10%">
                Alergias:
            </td>
            <td class="border-bottom font-size-10" width="40%">
                {!! nl2br($atencion->antecedAlergico) !!}
            </td>
        </tr>
    @endif


    @if(!is_null($atencion->antecedPatologico) || !is_null($atencion->antecedFamiliar))
        <tr>
            <td class="border-bottom font-size-10">
                Patológicos:
            </td>
            <td class="border-bottom font-size-10">
                {!! nl2br($atencion->antecedPatologico) !!}
            </td>
            <td class="border-bottom font-size-10">
                Familiares:
            </td>
            <td class="border-bottom font-size-10">
                {!! nl2br($atencion->antecedFamiliar) !!}
            </td>
        </tr>
    @endif


    @if(!is_null($atencion->antecedObstetrico) || !is_null($atencion->antecedentes))
        <tr>
            <td class="border-bottom font-size-10">
                Obstétricos:
            </td>
            <td class="border-bottom font-size-10">
                {!! nl2br($atencion->antecedObstetrico) !!}
            </td>
            <td class="border-bottom font-size-10">
                Otros:
            </td>
            <td class="border-bottom font-size-10">
                {!! nl2br($atencion->antecedentes) !!}
            </td>
        </tr>
    @endif


    </tbody>

</table>
</body>

</html>
