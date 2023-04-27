<html>

<body>
    @php
        $solicitud = needle($solicitud);
        // dd($solicitud);
    @endphp
    <table width="100%">
        <tr>
            <td colspan="12" class="title text-center"> <strong> FORMATO DE CONSENTIMIENTO INFORMADO </strong></td>
        </tr>
    </table>
    <table class="mt-5 cqx_csnmt_table" width="100%">
        <tr>
            <td>
                Establecimiento de salud {{ str_repeat('. ', 65) }} Fecha
                <strong>{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong>
            </td>
        </tr>
        <tr>
            <td>
                Yo <strong class="cqx_csnmt_dotted">{{ $solicitud->paciente_text }}</strong> identificado
                con Documento <strong class="cqx_csnmt_dotted">({{ $solicitud->tipoDocIdentidad }})</strong> N°
                <strong class="cqx_csnmt_dotted">{{ $solicitud->NroDocumento }} </strong> he sido
            </td>
        </tr>
        <tr>
            <td>
                informado por el <strong class="cqx_csnmt_dotted">Dr(a). {{ $solicitud->especialista_text }}</strong>
                acerca de mi enfermedad, los estudios y tratamientos que ella
            </td>
        </tr>
        <tr>
            <td>
                requiere.
            </td>
        </tr>
        <tr>
            <td>
                Padezco de
                <span class="cqx_csnmt_dotted">
                    {{ $solicitud->diagnosticos->map(function ($item) {return '(' . $item->CodigoCIE10 . ') ' . $item->Descripcion;})->implode(', ') }}
                </span>
                y el tratamiento o procedimiento propuesto consiste en (descripción en términos sencillos)
                <span class="cqx_csnmt_dotted">
                    {{ $solicitud->intervenciones->map(function ($item) {return '(' . $item->Codigo . ') ' . $item->Descripcion;})->implode(', ') }}
                </span>
                .
            </td>
        </tr>
        <tr>
            <td>
                Me ha informado de los riesgos, ventajas y beneficios del procedimiento, así como sobre la posibilidad
                de tratamientos alternativos {{ str_repeat('. ', 312) }}
            </td>
        </tr>
        <tr>
            <td>
                y se ha referido a las consecuencias de no tratamiento {{ str_repeat('. ', 164) }}
            </td>
        </tr>
    </table>
</body>

</html>
<style>
    .cqx_csnmt_dotted {
        border-bottom: 2px dotted black;
    }

    .cqx_csnmt_table {
        border-collapse: collapse;
        border-spacing: 0 15px;
    }

    .cqx_csnmt_table tr td {
        padding: 5px;
    }
</style>
