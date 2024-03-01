@php
    $rows = $esManual? 3: 6
@endphp
<table>
    <tr>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="42%"></td>
        <td colspan="1" width="15%"></td>
        <td colspan="1" width="6%"></td>
        <td colspan="1" width="6%"></td>
        <td colspan="1" width="6%"></td>
        <td colspan="1" width="6%"></td>
        <td colspan="1" width="8%"></td>
        <td colspan="1" width="6%"></td>
    </tr>
    <tr>
        <td colspan="9" class="bbrl bt bold dark">
            SUB COMPONENTE PRESTACIONAL (PROCEDIMIENTOS)
        </td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark">CÓDIGO</td>
        <td colspan="1" class="bbr bold dark">NOMBRE</td>
        <td colspan="1" class="bbr bold dark">CARACT</td>
        <td colspan="1" class="bbr bold dark">IND/PRES</td>
        <td colspan="1" class="bbr bold dark">EJE/ENTR</td>
        <td colspan="1" class="bbr bold dark">DX</td>
        <td colspan="1" class="bbr bold dark">RES</td>
        <td colspan="1" class="bbr bold dark">N° TICKET</td>
        <td colspan="1" class="bbr bold dark">PO</td>
    </tr>

    @for ($i = 0; $i < $rows; $i++)
        <tr>
            <td colspan="1" class="bbrl">&nbsp;</td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
        </tr>
    @endfor
</table>