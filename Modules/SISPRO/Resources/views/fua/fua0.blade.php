@php
    $tipoServicio = $fua->Atencion->IdTipoServicio==1?'CE': ($fua->Atencion->IdTipoServicio==2? 'EMER': ($fua->Atencion->IdTipoServicio==3? 'HOSP': null));
    $CodigoIpress = $fua->IpressRenaes;

    $CodigoIpress = fill($CodigoIpress, '0', 8);

@endphp

<table>
    <tr>
        <td colspan="1" width="10%"></td>
        <td colspan="1" width="10%"></td>
        <td colspan="1" width="10%"></td>
        <td colspan="1" width="10%"></td>
        <td colspan="1" width="40%"></td>
        <td colspan="1" width="20%"></td>
    </tr>
    <tr style="height: 10px;">
        <td colspan="5" class="bbrl bt text-left" style="padding: 1px;">
            {{-- <img src="{{ asset('fua/logo.png') }}" alt="" width="400px"> --}}
            <img src="{{ imgInline('fua/logo.png') }}" alt="" width="300px">
        </td>
        <td colspan="1" class="bbr bt" style='font-size: 10pt'>Cta: {{$fua->Atencion->IdCuenta}} ({{$tipoServicio}})</td>
    </tr>
    <tr>
        <td colspan="6" class="bbrl bold dark" style='font-weight: bold !important;'>FORMATO ÚNICO DE ATENCION - FUA</td>
    </tr>
    <tr>
        <td colspan="1" class="bb bl" rowspan="2"></td>
        <td colspan="3" class="bbr bl bold dark" style='font-weight: bold !important;' >NUMERO DE FORMATO</td>
        <td colspan="2" class="bbr" rowspan="2"></td>
    </tr>
    <tr style="height: 10px;">
        <!-- <td colspan="1" class="bbrl"></td> -->
        <td colspan="1" class="bbr bl" style='font-size: 11pt; padding: 1px; font-weight: bold !important;'>{{ $CodigoIpress }}</td>
        <td colspan="1" class="bbr" style='font-size: 11pt; padding: 1px; font-weight: bold !important;'>{{ $fua->Lote }}</td> 
        <td colspan="1" class="bbr" style='font-size: 11pt; padding: 1px; font-weight: bold !important;'> {{ $fua->Correlativo }}</td>
        <!-- <td colspan="2" class="bbr"></td> -->
    </tr>
</table>
