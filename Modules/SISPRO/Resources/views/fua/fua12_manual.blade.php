@php
    $items = [];
    $items = $catalogoManual->procedimientos();
@endphp
<table class="table-manual">
    <tr>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="25%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="25%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
    </tr>
    <tr>
        <td colspan="12" class="bbrl bt bold dark">
            PROCEDIMIENTOS/ DIAGNÓSTICOS POR IMÁGENES / LABORATORIO
        </td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark">CÓDIGO</td>
        <td colspan="1" class="bbr bold dark">NOMBRE</td>
        <td colspan="1" class="bbr bold dark">IND</td>
        <td colspan="1" class="bbr bold dark">EJE</td>
        <td colspan="1" class="bbr bold dark">DX</td>
        <td colspan="1" class="bbr bold dark">RES</td>

        <td colspan="1" class="bbr bold dark">CÓDIGO</td>
        <td colspan="1" class="bbr bold dark">NOMBRE</td>
        <td colspan="1" class="bbr bold dark">IND</td>
        <td colspan="1" class="bbr bold dark">EJE</td>
        <td colspan="1" class="bbr bold dark">DX</td>
        <td colspan="1" class="bbr bold dark">RES</td>
    </tr>

    @for ($i = 0; $i < count($items); $i+=2)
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
                    {{ $producto1? $producto1->Nombre: null }}</td>
                </div>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>

            <td colspan="1" class="bbr">{{ $codigo2 }}</td>
            <td colspan="1" class="bbr text-left celda">
                <div class="celda">
                    {{ $producto2? $producto2->Nombre: null }}
                </div>
            </td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
        </tr>
    @endfor
</table>