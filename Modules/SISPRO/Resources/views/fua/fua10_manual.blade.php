@php
    $items = [];
    $items = $catalogoManual->medicamentos();

    $middle = (int) ceil(count($items) / 2);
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
        <td colspan="10" class="bbrl bt bold dark">
            PRODUCTOS FARMACEUTICOS / MEDICAMENTOS
        </td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark">CÓDIGO SISMED</td>
        <td colspan="1" class="bbr bold dark">NOMBRE <br>
            <span class="fz5">(Denominación, Concentración, Presentación, Forma Farmaceutica)</span>
        </td>
        <td colspan="1" class="bbr bold dark">PRES</td>
        <td colspan="1" class="bbr bold dark">ENTRE</td>
        <td colspan="1" class="bbr bold dark">DX</td>

        <td colspan="1" class="bbr bold dark">CÓDIGO SISMED</td>
        <td colspan="1" class="bbr bold dark">NOMBRE <br>
            <span class="fz5">(Denominación, Concentración, Presentación, Forma Farmaceutica)</span>
        </td>
        <td colspan="1" class="bbr bold dark">PRES</td>
        <td colspan="1" class="bbr bold dark">ENTRE</td>
        <td colspan="1" class="bbr bold dark">DX</td>
    </tr>

    @php
        $index = 0;
    @endphp

    @for($i = 0; $i < count($items); $i+=2)
        @php
            $item1 = $items[$i]?? null;
            $codigo1 = $item1? $item1['Codigo']: null;
            $producto1 = $item1? $item1['Producto']: null;

            $item2 = $items[$i+1]?? null;
            $codigo2 = $item2? $item2['Codigo']: null;
            $producto2 = $item2? $item2['Producto']: null;
        @endphp
        <tr>
            <td colspan="1" class="bbrl">{{ $codigo1 }}</td>
            <td colspan="1" class="bbr text-left">
                <div class="celda">
                    {{ $producto1? $producto1->Nombre: null }}
                </div>
            </td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>

            <td colspan="1" class="bbr">{{ $codigo2 }}</td>
            <td colspan="1" class="bbr text-left">
                <div class="celda">
                    {{ $producto2? $producto2->Nombre: null }}
                </div>
            </td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
        </tr>
    @endfor
</table>