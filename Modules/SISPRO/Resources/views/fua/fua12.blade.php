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
        <td colspan="12" class="bbrl bt bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>
            PROCEDIMIENTOS/ DIAGNÓSTICOS POR IMÁGENES / LABORATORIO
        </td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>CÓDIGO</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>NOMBRE</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>IND</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>EJE</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>DX</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>RES</td>

        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>CÓDIGO</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>NOMBRE</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>IND</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>EJE</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>DX</td>
        <td colspan="1" class="bbr bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>RES</td>
    </tr>

    @for ($i = 0; $i < $fua->FuaProcedimientos->count(); $i+=2)
        @php
            $item1 = $fua->FuaProcedimientos->get($i)? $fua->FuaProcedimientos->get($i): null;
            $item2 = $fua->FuaProcedimientos->get($i+1)? $fua->FuaProcedimientos->get($i+1): null;
        @endphp
        <tr>
            {{-- <td colspan="1" class="bbrl">{{ $item1? $item1->Codigo: null }}</td> --}}
            <td colspan="1" class="bbrl" style=' font-size: 8pt; '>{{ $item1? $item1->CodigoCPMS: null }}</td>
            <td colspan="1" class="bbr text-left" style=' font-size: 8pt; '>{{ $item1? $item1->Producto->Nombre: null }}</td>
            <td colspan="1" class="bbr" style=' font-size: 8pt; '>{{ $item1? $item1->CantidadPrescrita: null }}</td>
            <td colspan="1" class="bbr" style=' font-size: 8pt; '>{{ $item1? ($item1->CantidadEjecutada>0? $item1->CantidadEjecutada: null): null }}</td>
            <td colspan="1" class="bbr" style=' font-size: 8pt; '>{{ $item1? $item1->NumeroDx: null }}</td>
            <td colspan="1" class="bbr" style=' font-size: 8pt; '>{{ $item1? $item1->Resultado: null }}</td>

            {{-- <td colspan="1" class="bbr">{{ $item2? $item2->Codigo: null }}</td> --}}
            <td colspan="1" class="bbr" style=' font-size: 8pt; '>{{ $item2? $item2->CodigoCPMS: null }}</td>
            <td colspan="1" class="bbr text-left" style=' font-size: 8pt; '>{{ $item2? $item2->Producto->Nombre: null }}</td>
            <td colspan="1" class="bbr" style=' font-size: 8pt; '>{{ $item2? $item2->CantidadPrescrita: null }}</td>
            <td colspan="1" class="bbr" style=' font-size: 8pt; '>{{ $item2? ($item2->CantidadEjecutada>0? $item2->CantidadEjecutada: null): null }}</td>
            <td colspan="1" class="bbr" style=' font-size: 8pt; '>{{ $item2? $item2->NumeroDx: null }}</td>
            <td colspan="1" class="bbr" style=' font-size: 8pt; '>{{ $item2? $item2->Resultado: null }}</td>
        </tr>
    @endfor
</table>
