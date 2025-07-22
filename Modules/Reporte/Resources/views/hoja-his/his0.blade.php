<tr>
    <td class="nb" colspan="4">LOTE</td>
    <td class="nb" colspan="3">CUADRO</td>
    <td style="font-size: 16.5pt" class="nb" colspan="14">HOSPITAL GENERAL
        {{ $params->firstWhere('Codigo', 'NOMBRE')->ValorTexto }} <br>
        {{ $params->firstWhere('Codigo', 'DIRECCION')->ValorTexto }} <br>
        TELEFONO: {{ $params->firstWhere('Codigo', 'TELEFONO')->ValorTexto }}
    </td>
    <td class="nb" colspan="7"></td>
</tr>
<tr>
    <td class="nb text-right" colspan="4">LOTE</td>
    <td class="" colspan="3"></td>
    <td class="nb" colspan="14" rowspan="6"></td>
    <!--td class="nb" colspan="7"></td-->
    <td class="" colspan="7">Firma y sello responsable HIS</td>
</tr>
<tr>
    <td class="nb" colspan="4"></td>
    <td class="nb" colspan="3"></td>
    {{-- <td class="nb" colspan="16"></td> --}}
    <td class="nb" colspan="7"></td>
</tr>
<tr>
    <td class="nb text-right" colspan="4">PAGINA</td>
    <td class="" colspan="3"></td>
    {{-- <td class="nb" colspan="16">06</td> --}}
    <td  class="" colspan="7" rowspan="3"></td>
    <!--td class="" colspan="7" style="font-size: 8.5pt">Firma y sello responsable HIS</td-->
</tr>
<tr>
    <td  class="nb" colspan="4"></td>
    <td  class="nb" colspan="3"></td>
    {{-- <td class="nb" colspan="16"></td> --}}
    <!--td  class="" colspan="7" rowspan="3"></td-->
</tr>
<tr>
    <td class="nb text-right" colspan="4">FECHA PROCES.</td>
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
    <td class="nb text-right" colspan="4">DNI DIGITADOR</td>
    <td class="" colspan="3"></td>
    <td class="nb bold" colspan="14" style="font-size: 20.5pt">Registro Diario de Atención y Otras Actividades de Salud</td>
    <td class="" colspan="1">1</td>
    <td class="dark" colspan="6">TURNO</td>
</tr>
<tr>
    <td class="nb" colspan="4"></td>
    <td class="nb" colspan="3"></td>
    <td class="nb" colspan="14">&nbsp;</td>
    <td class="nb" colspan="7">
        {{ isset($hisAtenciones[0]) ? $hisAtenciones[0]->Turno->Nombre : '' }}
    </td>
</tr>
