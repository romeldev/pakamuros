<tr >
    <td class="nb" colspan="4"  style="font-size: 10px">LOTE</td>
    <td class="nb" colspan="3"  style="font-size: 10px">CUADRO</td>
    <td class="nb" colspan="14"  style="font-size: 13px" >HOSPITAL GENERAL
        {{ $params->firstWhere('Codigo', 'NOMBRE')->ValorTexto }} <br>
        {{ $params->firstWhere('Codigo', 'DIRECCION')->ValorTexto }} <br>
        TELEFONO: {{ $params->firstWhere('Codigo', 'TELEFONO')->ValorTexto }}
    </td>
    <td class="nb" colspan="7"></td>
</tr>
<tr>
    <td class="nb text-right" colspan="4" style="font-size: 8px">LOTE</td>
    <td class="" colspan="3"></td>
    <td class="nb" colspan="14" rowspan="6"></td>
    <td class="nb" colspan="7"></td>
</tr>
<tr>
    <td class="nb" colspan="4"></td>
    <td class="nb" colspan="3"></td>
    {{-- <td class="nb" colspan="16"></td> --}}
    <td class="nb" colspan="7"></td>
</tr>
<tr>
    <td class="nb text-right" colspan="4" style="font-size: 8px">PAGINA</td>
    <td class="" colspan="3"></td>
    {{-- <td class="nb" colspan="16">06</td> --}}
    <td class="" colspan="7" style="font-size: 8px">Firma y sello responsable HIS</td>
</tr>
<tr>
    <td class="nb" colspan="4"></td>
    <td class="nb" colspan="3"></td>
    {{-- <td class="nb" colspan="16"></td> --}}
    <td class="" colspan="7" rowspan="3"></td>
</tr>
<tr>
    <td class="nb text-right" colspan="4" style="font-size: 8px">FECHA PROCES.</td>
    <td class="" colspan="3"></td>
    {{-- <td class="nb" colspan="16">06</td> --}}
    {{-- <td class="nb" colspan="7">firma</td> --}}
</tr>
<tr>
    <td class="nb" colspan="4"></td>
    <td class="nb" colspan="3"></td>
    {{-- <td class="nb" colspan="16"></td> --}}
    {{-- <td class="nb" colspan="7"></td> --}}
</tr>
<tr>
    <td class="nb text-right" colspan="4" style="font-size: 8px">DNI DIGITADOR</td>
    <td class="" colspan="3"></td>
    <td class="nb bold" colspan="14" style="font-size: 16px">Registro Diario de Atención y Otras Actividades de Salud</td>
    <td class="" colspan="1" style="font-size: 10px">1</td>
    <td class="dark" colspan="6" style="font-size: 8px">TURNO</td>
</tr>
<tr>
    <td class="nb" colspan="4"></td>
    <td class="nb" colspan="3"></td>
    <td class="nb" colspan="14">&nbsp;</td>
    <td class="nb" colspan="7" style="font-size: 8px">
        {{ $turno }}
    </td>
</tr>
