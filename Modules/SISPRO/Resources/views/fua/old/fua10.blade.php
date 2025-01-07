@php
$fua->load('FuaMedicamentos.Producto');
// $fua->FuaMedicamentos->pop();
@endphp
<table>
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

    @for ($i = 0; $i < $fua->FuaMedicamentos->count(); $i+=2)
        @php
            $item1 = $fua->FuaMedicamentos->get($i)? $fua->FuaMedicamentos->get($i): null;
            $item2 = $fua->FuaMedicamentos->get($i+1)? $fua->FuaMedicamentos->get($i+1): null;
        @endphp
        <tr>
            <td colspan="1" class="bbrl">{{ $item1? $item1->Codigo: null }}</td>
            <td colspan="1" class="bbr text-left">{{ $item1? $item1->Producto->Descripcion: null }}</td>
            <td colspan="1" class="bbr">{{ $item1? $item1->CantidadPrescrita: null }}</td>
            <td colspan="1" class="bbr">{{ $item1? ($item1->CantidadEntregada>0? $item1->CantidadEntregada: null): null }}</td>
            <td colspan="1" class="bbr">{{ $item1? $item1->NumeroDx: null }}</td>

            <td colspan="1" class="bbr">{{ $item2? $item2->Codigo: null }}</td>
            <td colspan="1" class="bbr text-left">{{ $item2? $item2->Producto->Descripcion: null }}</td>
            <td colspan="1" class="bbr">{{ $item2? $item2->CantidadPrescrita: null }}</td>
            <td colspan="1" class="bbr">{{ $item2? ($item2->CantidadEntregada>0? $item2->CantidadEntregada: null): null }}</td>
            <td colspan="1" class="bbr">{{ $item2? $item2->NumeroDx: null }}</td>
        </tr>
    @endfor

</table>