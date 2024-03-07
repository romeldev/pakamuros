@php
$tratamiento = needle($tratamiento);
@endphp
<table width="100%" class="mt-3 tbl-unbreaker">
    <tbody class="border-box">
        <tr>
            <td colspan="5"></td>
            <td>
                <b>FECHA: </b>{{ $tratamiento->fecha }}
            </td>
        </tr>
        <tr>
            <td width="15%">
                <b>EDAD: </b> {{ $tratamiento->edad }}
            </td>
            <td width="15%">
                <b>PESO: </b>{{ $tratamiento->peso }}
            </td>
            <td width="15%">
                <b>TALLA: </b>{{ $tratamiento->talla }}
            </td>
            <td width="15%">
                <b>T <sup>°</sup>: </b>{{ $tratamiento->temperatura }}
            </td>
            <td width="15%">
                <b>P.A: </b>{{ $tratamiento->presion_arterial }}
            </td>
            <td></td>
        </tr>
        <tr>
            <td colspan="6">
                <b>MOTIVO DE ATENCIÓN: </b>{{ $tratamiento->motivo_atencion }}
            </td>
        </tr>
        <tr>
            <td colspan="6">
                <b>DIAGNOSTICO / CIE-10: </b>{{ $tratamiento->diagnosticos_text }}
            </td>
        </tr>
        <tr>
            <td colspan="6">
                <b>TRATAMIENTO / CDT: </b>{{ $tratamiento->tratamientos_text }}
            </td>
        </tr>
        <tr>
            <td colspan="6">
                <b>MEDICAMENTOS / INSUMOS: </b>{{ $tratamiento->motivo_atencion }}
            </td>
        </tr>
    </tbody>
</table>
