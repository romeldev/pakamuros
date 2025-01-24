@php
    $intervenciones = $kardex->Seguimientos
        ->map(function ($seg) {
            return $seg->IntervencionesEjecutadas;
        })
        ->flatten();
    $cateteres = $intervenciones->where('Intervencion.IdTipo', 1);
    $sondasNaso = $intervenciones->where('Intervencion.IdTipo', 2);
    $sondasVesical = $intervenciones->where('Intervencion.IdTipo', 3);
    $oxigenoterapia = $intervenciones->where('Intervencion.IdTipo', 4);
    $funciones = $intervenciones->where('Intervencion.IdTipo', 5);
    $balances = $intervenciones->where('Intervencion.IdTipo', 6);
    $hemotest = $intervenciones->where('Intervencion.IdTipo', 7);
    $otros = $intervenciones->where('Intervencion.IdTipo', 8);
    // dd($cateteres);
@endphp
<tr>
    <th width="5%" rowspan="8" colspan="2" class="border-box text-left vertical-text">
        INTERVENCIONES DE ENFERMERIA
    </th>
    <th colspan="6" class="border-box text-left">CATÉTER INTRAVENOSO PERIFÉRICO</th>
</tr>
<tr>
    <th colspan="6" class="border-box text-left">SONDA NASOGÁSTRICA/SONDA OROGÁSTRICA</th>
</tr>
<tr>
    <th colspan="6" class="border-box text-left">SONDA VESICAL</th>
</tr>
<tr>
    <th colspan="6" class="border-box text-left">OXIGENOTERAPIA</th>
</tr>
<tr>
    <th colspan="6" class="border-box text-left">CONTROL DE FUNCIONES VITALES</th>
</tr>
<tr>
    <th colspan="6" class="border-box text-left">BALANCE HIDRICO</th>
</tr>
<tr>
    <th colspan="3" class="border-box text-left">HEMOGLUCOTEST</th>
    <th colspan="3" class="border-box text-left"></th>
</tr>
<tr>
    <th colspan="6" class="border-box text-left"></th>
</tr>
