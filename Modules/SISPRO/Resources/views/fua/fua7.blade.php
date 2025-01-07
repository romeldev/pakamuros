@php
    $fua->load('FuaDiagnosticos.Diagnostico');

    $fuaDiagnosticos = $fua->FuaDiagnosticos->sortBy('NumeroDx')->values(); // ordenar los diagnosticos por NumeroDx

    $diagnosticos = [];

    for ($i=0; $i < 6; $i++) {
        $diagnosticos[$i] = $fuaDiagnosticos->get($i);
    }
@endphp
<table>
    <tr>
        <td colspan="1" width="4%"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="6%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="6%"></td>
    </tr>
    <tr>
        <td colspan="9" class="bbrl bt bold dark" style='font-weight: bold !important; padding: 1px;'>DIAGNÓSTICOS</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" rowspan="2" style='font-weight: bold !important; padding: 1px;'>N°</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important; padding: 1px;'>DESCRIPCIÓN</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>INGRESO</td>
        <td colspan="3" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>EGRESO</td>
    </tr>
    <tr>
        <!-- <td colspan="1" class="bbrl">N°</td>
        <td colspan="1" class="bbr">DESCRIPCIÓN</td> -->
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>P</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>D</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>R</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>CIE-10</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>D</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>R</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>CIE-10</td>
    </tr>

    @foreach ($diagnosticos as $key => $dx)

        @if ($dx)
            @php
                $esIngreso = $dx->TipoIE=='I';
            @endphp
            <tr>
                <td colspan="1" class="bbrl" style='font-size: 6.5pt'>{{ $key+1 }}</td>
                <td colspan="1" class="bbr text-left" style='font-size: 6.5pt'>{{ $dx->Diagnostico->Descripcion }}</td>
                <td colspan="1" class="bbr"  style='font-size: 6.5pt'>{{ $esIngreso? ($dx->TipoDPR=='P'? 'X': null): null }}</td>
                <td colspan="1" class="bbr" style='font-size: 6.5pt'>{{ $esIngreso? ($dx->TipoDPR=='D'? 'X': null): null }}</td>
                <td colspan="1" class="bbr" style='font-size: 6.5pt'>{{ $esIngreso? ($dx->TipoDPR=='R'? 'X': null): null }}</td>
                <td colspan="1" class="bbr" style='font-size: 6.5pt'>{{ $esIngreso? $dx->Diagnostico->Codigo: null }}</td>
                <td colspan="1" class="bbr" style='font-size: 6.5pt'>{{ !$esIngreso? ($dx->TipoDPR=='D'? 'X': null): null }}</td>
                <td colspan="1" class="bbr" style='font-size: 6.5pt'>{{ !$esIngreso? ($dx->TipoDPR=='R'? 'X': null): null }}</td>
                <td colspan="1" class="bbr" style='font-size: 6.5pt'>{{ !$esIngreso? $dx->Diagnostico->Codigo: null }}</td>
            </tr>          
        @else
            <tr>
                <td colspan="1" class="bbrl" style='font-size: 6.5pt'>{{ $key+1 }}</td>
                <td colspan="1" class="bbr"></td>
                <td colspan="1" class="bbr"></td>
                <td colspan="1" class="bbr"></td>
                <td colspan="1" class="bbr"></td>
                <td colspan="1" class="bbr"></td>
                <td colspan="1" class="bbr"></td>
                <td colspan="1" class="bbr"></td>
                <td colspan="1" class="bbr"></td>
            </tr>
        @endif
    @endforeach
</table>