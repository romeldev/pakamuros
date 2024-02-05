@php
    $fua->load('FuaProcedimientos.Producto');
    // $fua->FuaFuaProcedimientos->pop(); 
@endphp
<table>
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

    @for ($i = 0; $i < $fua->FuaProcedimientos->count(); $i+=2)
        @php
            $item1 = $fua->FuaProcedimientos->get($i)? $fua->FuaProcedimientos->get($i): null;
            $item2 = $fua->FuaProcedimientos->get($i+1)? $fua->FuaProcedimientos->get($i+1): null;
        @endphp
        <tr>
            {{-- <td colspan="1" class="bbrl">{{ $item1? $item1->Codigo: null }}</td> --}}
            <td colspan="1" class="bbrl">{{ $item1? $item1->CodigoCPMS: null }}</td>
            <td colspan="1" class="bbr text-left">{{ $item1? $item1->Producto->Nombre: null }}</td>
            <td colspan="1" class="bbr">{{ $item1? $item1->CantidadPrescrita: null }}</td>
            <td colspan="1" class="bbr">{{ $item1? ($item1->CantidadEjecutada>0? $item1->CantidadEjecutada: null): null }}</td>
            <td colspan="1" class="bbr">{{ $item1? $item1->NumeroDx: null }}</td>
            <td colspan="1" class="bbr">{{ $item1? $item1->Resultado: null }}</td>

            {{-- <td colspan="1" class="bbr">{{ $item2? $item2->Codigo: null }}</td> --}}
            <td colspan="1" class="bbr">{{ $item2? $item2->CodigoCPMS: null }}</td>
            <td colspan="1" class="bbr text-left">{{ $item2? $item2->Producto->Nombre: null }}</td>
            <td colspan="1" class="bbr">{{ $item2? $item2->CantidadPrescrita: null }}</td>
            <td colspan="1" class="bbr">{{ $item2? ($item2->CantidadEjecutada>0? $item1->CantidadEjecutada: null): null }}</td>
            <td colspan="1" class="bbr">{{ $item2? $item2->NumeroDx: null }}</td>
            <td colspan="1" class="bbr">{{ $item2? $item2->Resultado: null }}</td>
        </tr>
    @endfor
</table>