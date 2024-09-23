@php
    $items = [];
    $items = $catalogoManual->medicamentos;
@endphp
<table class="table-manual">
    <tr>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="30%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="30%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
    </tr>
    <tr>
        <td colspan="10" class="bbrl bt bold dark" style='font-weight: bold !important; '>
            PRODUCTOS FARMACEUTICOS / MEDICAMENTOS
        </td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important; '>CÓDIGO SISMED</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; '>NOMBRE <br>
            <span class="fz5" style='font-weight: bold !important; '>(Denominación, Concentración, Presentación, Forma Farmaceutica)</span>
        </td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; '>PRES</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; '>ENTRE</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; '>DX</td>

        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; '>CÓDIGO SISMED</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; '>NOMBRE <br>
            <span class="fz5" style='font-weight: bold !important; '>(Denominación, Concentración, Presentación, Forma Farmaceutica)</span>
        </td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; '>PRES</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; '>ENTRE</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; '>DX</td>
    </tr>

    @php
        $index = 0;
    @endphp

    @for($i = 0; $i < count($items); $i+=2)
        @php
            $item1 = $items[$i]?? null;
            $codigo1 = $item1? $item1['codigo']: null;
            $producto1 = $item1? $item1['nombre']: null;

            $item2 = $items[$i+1]?? null;
            $codigo2 = $item2? $item2['codigo']: null;
            $producto2 = $item2? $item2['nombre']: null;
        @endphp
        <tr>
            <td colspan="1" class="bbrl"  style=' font-size: 6.3pt; font-weight: bold !important;'>{{ $codigo1 }}</td>
            <td colspan="1" class="bbr text-left">
                <div class="celda"  style=' font-size: 6.3pt; font-weight: bold !important;'>
                    {{ $producto1 }}
                </div>
            </td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>

            <td colspan="1" class="bbr"  style=' font-size: 6.3pt; font-weight: bold !important;'>{{ $codigo2 }}</td>
            <td colspan="1" class="bbr text-left">
                <div class="celda"  style=' font-size: 6.3pt; font-weight: bold !important;'>
                    {{ $producto2 }}
                </div>
            </td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
        </tr>
    @endfor
</table>