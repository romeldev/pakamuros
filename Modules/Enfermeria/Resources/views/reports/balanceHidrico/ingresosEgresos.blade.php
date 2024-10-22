@php
    $detalle = $balanceHidrico->ParametroSum;

    $parametro = function($idParametro, $turno = null) use ($detalle) {
        return $detalle->filter(function($item) use ($idParametro, $turno) {
            return $item->IdParametro == $idParametro && ($turno ? $item->Turno == $turno : true);
        })->first();
    };

    //$turnos = ['M','T','N'];
    
    $ingreso = [
        'DIET' => [],
        'HIDR' => [],
        'TRATVOE' => [],
        'NACL' => [],
        'DEXT' => [],
        'SOL01' => [],
        'SOL02' => [],
        'SOL03' => [],
        'PG' => [],
        'PFC' => [],
        'HEM01' => [],
        'HEM02' => [],
        'HEM03' => [],
        'TRATVPA' => [],
        'NUTR' => [],
        'H2OX' => [],
    ];

    $egreso = [
        'DIUR' => [],
        'DEP' => [],
        'VOM' => [],
        'ASP' => [],
        'DRE01' => [],
        'DRE02' => [],
        'DRE03' => [],
        'DRE04' => [],
        'OE01' => [],
        'OE02' => [],
        'OE03' => [],
        'BAS' => [],
        'FIFE' => [],
        'TAQP' => [],
        'VMTRAQ' => [],
        'DIAF' => [],
    ];

    function sumarTurnos($data) {
        $suma = [
            'M' => array_sum(array_column($data, 'M')),
            'T' => array_sum(array_column($data, 'T')),
            'N' => array_sum(array_column($data, 'N')),
        ];

        return $suma;
    };

    /*function colorTurno($codigo){
        $turno = $turnos->find($turno => $turno->Codigo == $codigo);
        return $turno->Color;
    }*/

@endphp
<tbody>
    <tr class="bg-grey">
        <td style="font-size: 1.2rem" colspan="7">INGRESOS</td>
        <td style="font-size: 1.2rem" colspan="6">EGRESOS</td>
    </tr>

    <tr class="bg-grey">

        <td colspan="3"></td>
        @foreach ( $turnos as $turno )
            <td style="font-size: 1.2rem" >{{ $turno->Codigo}}</td>
        @endforeach
        <td style="font-size: 1.2rem" >TOTAL</td>
        <td colspan="2"></td>

        @foreach ( $turnos as $turno )
            <td style="font-size: 1.2rem" >{{ $turno->Codigo}}</td>
        @endforeach
        <td style="font-size: 1.2rem" >TOTAL</td>

    </tr>

    <tr>
        <td class="bg-grey" rowspan="3">Vía Oral / Enteral</td>
        <td colspan="2">DIETA</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['DIET'][$turno->Codigo] = $parametro(1,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['DIET'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['DIET'])->sum() ?: ''}}</td>

        <td colspan="2">DIURESIS</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DIUR'][$turno->Codigo] = $parametro(17,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['DIUR'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DIUR'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td colspan="2">HIDRATACIÓN</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['HIDR'][$turno->Codigo] = $parametro(2,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['HIDR'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['HIDR'])->sum() ?: ''}}</td>

        <td colspan="2">DEPOSICIÓN</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DEP'][$turno->Codigo] = $parametro(18,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['DEP'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DEP'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td colspan="2">TRATAMIENTO</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['TRATVOE'][$turno->Codigo] = $parametro(3,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['TRATVOE'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['TRATVOE'])->sum() ?: ''}}</td>

        <td colspan="2">VÓMITO</td>
        @foreach ( $turnos as $turno )
            @php($egreso['VOM'][$turno->Codigo] = $parametro(19,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['VOM'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['VOM'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="bg-grey" rowspan="12">Vía <br>Paren<br>teral</td>
        <td class="bg-grey" rowspan="5">Solu<br>ciones</td>
        <td class="text-left">Cloruro de Sodio al 0.9%</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['NACL'][$turno->Codigo] = $parametro(4,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['NACL'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['NACL'])->sum() ?: ''}}</td>

        <td colspan="2">ASPIRACIÓN</td>
        @foreach ( $turnos as $turno )
            @php($egreso['ASP'][$turno->Codigo] = $parametro(20,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['ASP'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['ASP'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="text-left">Dextrosa</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['DEXT'][$turno->Codigo] = $parametro(5,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['DEXT'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['DEXT'])->sum() ?: ''}}</td>

        <td class="bg-grey" rowspan="4">DRENAJE</td>
        <td class="text-left">{{$parametro(21)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DRE01'][$turno->Codigo] = $parametro(21,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['DRE01'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DRE01'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="text-left">{{$parametro(6)->Descripcion ?? '.'}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['SOL01'][$turno->Codigo] = $parametro(6,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['SOL01'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['SOL01'])->sum() ?: ''}}</td>

        <td class="text-left">{{$parametro(22)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DRE02'][$turno->Codigo] = $parametro(22,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['DRE02'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DRE02'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="text-left">{{$parametro(7)->Descripcion ?? '.'}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['SOL02'][$turno->Codigo] = $parametro(7,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['SOL02'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['SOL02'])->sum() ?: ''}}</td>

        <td class="text-left">{{$parametro(23)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DRE03'][$turno->Codigo] = $parametro(23,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['DRE03'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DRE03'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="text-left">{{$parametro(8)->Descripcion ?? '.'}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['SOL03'][$turno->Codigo] = $parametro(8,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['SOL03'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['SOL03'])->sum() ?: ''}}</td>

        <td class="text-left">{{$parametro(24)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DRE04'][$turno->Codigo] = $parametro(24,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['DRE04'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DRE04'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="bg-grey" rowspan="5">Hemo<br>de<br>rivados</td>
        <td class="text-left">Paquete Globular</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['PG'][$turno->Codigo] = $parametro(9,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['PG'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['PG'])->sum() ?: ''}}</td>

        <td class="bg-grey" rowspan="3">OTROS<br>EGRESOS</td>
        <td class="text-left">{{$parametro(25)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['OE01'][$turno->Codigo] = $parametro(25,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['OE01'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['OE01'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="text-left">Plasma Fresco Congelado</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['PFC'][$turno->Codigo] = $parametro(10,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['PFC'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['PFC'])->sum() ?: ''}}</td>

        <td class="text-left">{{$parametro(26)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['OE02'][$turno->Codigo] = $parametro(26,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['OE02'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['OE02'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="text-left">{{$parametro(11)->Descripcion ?? '.'}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['HEM01'][$turno->Codigo] = $parametro(11,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['HEM01'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['HEM01'])->sum() ?: ''}}</td>

        <td class="text-left">{{$parametro(27)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['OE03'][$turno->Codigo] = $parametro(27,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['OE03'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['OE03'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="text-left">{{$parametro(12)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['HEM02'][$turno->Codigo] = $parametro(12,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['HEM02'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['HEM02'])->sum() ?: ''}}</td>

        <td class="bg-grey" rowspan="5">PÉR<br>DIDAS<br><br>INSEN<br>SIBLES</td>
        <td class="text-left">Basales</td>
        @foreach ( $turnos as $turno )
            @php($egreso['BAS'][$turno->Codigo] = $parametro(28,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['BAS'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['BAS'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="text-left">{{$parametro(13)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['HEM03'][$turno->Codigo] = $parametro(13,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['HEM03'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['HEM03'])->sum() ?: ''}}</td>

        <td class="text-left">Fiebre/Febrícula</td>
        @foreach ( $turnos as $turno )
            @php($egreso['FIFE'][$turno->Codigo] = $parametro(29,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['FIFE'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['FIFE'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td colspan="2">TRATAMIENTO</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['TRATVPA'][$turno->Codigo] = $parametro(14,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['TRATVPA'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['TRATVPA'])->sum() ?: ''}}</td>

        <td class="text-left">Taquipnea</td>
        @foreach ( $turnos as $turno )
            @php($egreso['TAQP'][$turno->Codigo] = $parametro(30,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['TAQP'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['TAQP'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td colspan="2">NUTRICIÓN</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['NUTR'][$turno->Codigo] = $parametro(15,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['NUTR'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['NUTR'])->sum() ?: ''}}</td>

        <td class="text-left">VM/Traqueotomía</td>
        @foreach ( $turnos as $turno )
            @php($egreso['VMTRAQ'][$turno->Codigo] = $parametro(31,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['VMTRAQ'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['VMTRAQ'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td colspan="3">AGUA DE OXIDACIÓN</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['H2OX'][$turno->Codigo] = $parametro(16,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $ingreso['H2OX'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['H2OX'])->sum() ?: ''}}</td>

        <td class="text-left">Sudoración/Diaforesis</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DIAF'][$turno->Codigo] = $parametro(32,$turno->Codigo)->Total?? 0)
            <td style="color: {{$turno->Color}}">{{ $egreso['DIAF'][$turno->Codigo] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DIAF'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        @php($ingresosT = sumarTurnos($ingreso))
        @php($totalI = $ingresosT['M'] + $ingresosT['T'] + $ingresosT['N'])
        <td colspan="3"><strong>TOTAL DE INGRESOS</strong></td>
        @foreach ( $turnos as $turno )
            <td style="color: {{$turno->Color}}">{{ $ingresosT[$turno->Codigo] }}</td>
        @endforeach
        <td>{{ $totalI}}</td>

        @php($egresosT = sumarTurnos($egreso))
        @php($totalE = $egresosT['M'] + $egresosT['T'] + $egresosT['N'])
        <td colspan="2"><strong>TOTAL DE EGRESOS</strong></td>
        @foreach ( $turnos as $turno )
            <td style="color: {{$turno->Color}}">{{ $egresosT[$turno->Codigo] }}</td>
        @endforeach
        <td>{{ $totalE }}</td>
    </tr>

    <tr>
        <td style="height: 20px" colspan="13"><strong>BALANCE =</strong> {{ ($totalI - $totalE) >= 0 ? '+' : '' }}{{ $totalI - $totalE}}</td>
    </tr>
</tbody>