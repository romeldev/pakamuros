@php
    $intervenciones = $kardex->Seguimientos
        ->map(function ($seg) {
            return $seg->IntervencionesEjecutadas;
        })
        ->flatten();
    $cateteres = $intervenciones->where('IdTipo', 1);
    $sondasNaso = $intervenciones->where('IdTipo', 2);
    $sondasVesical = $intervenciones->where('IdTipo', 3);
    $oxigenoterapia = $intervenciones->where('IdTipo', 4);
    $funciones = $intervenciones->where('IdTipo', 5);
    $balances = $intervenciones->where('IdTipo', 6);
    $hemotest = $intervenciones->where('IdTipo', 7);
    $otros = $intervenciones->where('IdTipo', 8);
@endphp
<tr>
    <th width="5%" rowspan="9" colspan="2" class="border-box text-left vertical-text">
        INTERVENCIONES DE ENFERMERIA
    </th>
    <th colspan="6" class="border-box text-left">CATÉTER INTRAVENOSO PERIFÉRICO</th>
    @foreach ($axis_x as $seg)
        <td colspan="3" class="border-box text-left">
            @foreach (collect($cateteres)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                @include('enfermeria::reports.kardex.components.administracion', [
                    'text' => $admin->Turno->Codigo . ' = ' . $admin->Valor,
                    'textColor' => $admin->Turno->Color,
                    'admin' => $admin,
                ])
            @endforeach
        </td>
    @endforeach
    @for ($i = 0; $i < $cellLess; $i++)
        <td colspan="3" class="border-box text-center"></td>
    @endfor
</tr>
<tr>
    <th colspan="6" class="border-box text-left">SONDA NASOGÁSTRICA/SONDA OROGÁSTRICA</th>
    @foreach ($axis_x as $seg)
        <td colspan="3" class="border-box text-left">
            @foreach (collect($sondasNaso)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                @include('enfermeria::reports.kardex.components.administracion', [
                    'text' => $admin->Turno->Codigo . ' = ' . $admin->Valor,
                    'textColor' => $admin->Turno->Color,
                    'admin' => $admin,
                ])
            @endforeach
        </td>
    @endforeach
    @for ($i = 0; $i < $cellLess; $i++)
        <td colspan="3" class="border-box text-center"></td>
    @endfor
</tr>
<tr>
    <th colspan="6" class="border-box text-left">SONDA VESICAL</th>
    @foreach ($axis_x as $seg)
        <td colspan="3" class="border-box text-left">
            @foreach (collect($sondasVesical)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                @include('enfermeria::reports.kardex.components.administracion', [
                    'text' => $admin->Turno->Codigo,
                    'textColor' => $admin->Turno->Color,
                    'admin' => $admin,
                ])
            @endforeach
        </td>
    @endforeach
    @for ($i = 0; $i < $cellLess; $i++)
        <td colspan="3" class="border-box text-center"></td>
    @endfor
</tr>
<tr>
    <th colspan="6" class="border-box text-left">OXIGENOTERAPIA</th>
    @foreach ($axis_x as $seg)
        <td colspan="3" class="border-box text-left">
            @foreach (collect($oxigenoterapia)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                @include('enfermeria::reports.kardex.components.administracion', [
                    'text' => $admin->Turno->Codigo,
                    'textColor' => $admin->Turno->Color,
                    'admin' => $admin,
                ])
            @endforeach
        </td>
    @endforeach
    @for ($i = 0; $i < $cellLess; $i++)
        <td colspan="3" class="border-box text-center"></td>
    @endfor
</tr>
<tr>
    <th colspan="6" class="border-box text-left">CONTROL DE FUNCIONES VITALES</th>
    @foreach ($axis_x as $seg)
        <td colspan="3" class="border-box text-left">
            @foreach (collect($funciones)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                @include('enfermeria::reports.kardex.components.administracion', [
                    'text' => $admin->Turno->Codigo,
                    'textColor' => $admin->Turno->Color,
                    'admin' => $admin,
                ])
            @endforeach
        </td>
    @endforeach
    @for ($i = 0; $i < $cellLess; $i++)
        <td colspan="3" class="border-box text-center"></td>
    @endfor
</tr>
<tr>
    <th colspan="6" class="border-box text-left">BALANCE HIDRICO</th>
    @foreach ($axis_x as $seg)
        <td colspan="3" class="border-box text-left">
            @foreach (collect($balances)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                @include('enfermeria::reports.kardex.components.administracion', [
                    'text' => $admin->Turno->Codigo,
                    'textColor' => $admin->Turno->Color,
                    'admin' => $admin,
                ])
            @endforeach
        </td>
    @endforeach
    @for ($i = 0; $i < $cellLess; $i++)
        <td colspan="3" class="border-box text-center"></td>
    @endfor
</tr>
@foreach ($axis_x as $key_x => $seg)
    <tr>
        @if ($key_x === 0)
            <th colspan="3" rowspan="2" class="border-box text-left">HEMOGLUCOTEST</th>
            <th colspan="3" class="border-box text-left">FRECUENCIA</th>
        @endif
        <td colspan="3" class="border-box text-left">
            @foreach (collect($hemotest)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                @include('enfermeria::reports.kardex.components.administracion', [
                    'text' => $admin->FrecuenciaText,
                    'hiddenState' => true,
                    'admin' => $admin,
                ])
            @endforeach
        </td>
        @for ($i = 0; $i < $cellLess; $i++)
            <td colspan="3" class="border-box text-center"></td>
        @endfor
    </tr>
    <tr>
        @if ($key_x === 0)
            <th colspan="3" class="border-box text-left">HORARIO-RESULTADO</th>
        @endif
        <td colspan="3" class="border-box text-left">
            @foreach (collect($hemotest)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                @include('enfermeria::reports.kardex.components.administracion', [
                    'text' => $admin->FechaHoraEjecucion->format('H'),
                    'textColor' => $admin->Turno->Color,
                    'textSup' => $admin->Valor,
                    'admin' => $admin,
                ])
            @endforeach
        </td>
        @for ($i = 0; $i < $cellLess; $i++)
            <td colspan="3" class="border-box text-center"></td>
        @endfor
    </tr>
@endforeach

<tr>
    <th colspan="6" class="border-box text-left">OTROS</th>
    @foreach ($axis_x as $seg)
        <td colspan="3" class="border-box text-left">
            @foreach (collect($otros)->where('IdSeguimiento', $seg->IdSeguimiento) as $key => $admin)
                @include('enfermeria::reports.kardex.components.administracion', [
                    'text' => $admin->IntervencionText,
                    'textColor' => $admin->Turno->Color,
                    'admin' => $admin,
                ])
            @endforeach
        </td>
    @endforeach
    @for ($i = 0; $i < $cellLess; $i++)
        <td colspan="3" class="border-box text-center"></td>
    @endfor
</tr>
