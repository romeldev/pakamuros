@php
    $turnos = ['M','T','N'];
    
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
    }

@endphp
<tbody>
    <tr class="bg-grey">
        <td style="font-size: 1.2rem" colspan="7">INGRESOS</td>
        <td style="font-size: 1.2rem" colspan="6">EGRESOS</td>
    </tr>

    <tr class="bg-grey">

        <td colspan="3"></td>
        @foreach ( $turnos as $turno )
            <td style="font-size: 1.2rem" >{{ $turno}}</td>
        @endforeach
        <td style="font-size: 1.2rem" >TOTAL</td>
        <td colspan="2"></td>

        @foreach ( $turnos as $turno )
            <td style="font-size: 1.2rem" >{{ $turno}}</td>
        @endforeach
        <td style="font-size: 1.2rem" >TOTAL</td>

    </tr>

    <tr>
        <td class="bg-grey" rowspan="3">Vía Oral / Enteral</td>
        <td colspan="2">DIETA</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['DIET'][$turno] = $balanceHidrico->parametro(1,$turno)->Total?? 0)
            <td>{{ $ingreso['DIET'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['DIET'])->sum() ?: ''}}</td>

        <td colspan="2">DIURESIS</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DIUR'][$turno] = $balanceHidrico->parametro(17,$turno)->Total?? 0)
            <td>{{ $egreso['DIUR'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DIUR'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td colspan="2">HIDRATACIÓN</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['HIDR'][$turno] = $balanceHidrico->parametro(2,$turno)->Total?? 0)
            <td>{{ $ingreso['HIDR'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['HIDR'])->sum() ?: ''}}</td>

        <td colspan="2">DEPOSICIÓN</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DEP'][$turno] = $balanceHidrico->parametro(18,$turno)->Total?? 0)
            <td>{{ $egreso['DEP'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DEP'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td colspan="2">TRATAMIENTO</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['TRATVOE'][$turno] = $balanceHidrico->parametro(3,$turno)->Total?? 0)
            <td>{{ $ingreso['TRATVOE'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['TRATVOE'])->sum() ?: ''}}</td>

        <td colspan="2">VÓMITO</td>
        @foreach ( $turnos as $turno )
            @php($egreso['VOM'][$turno] = $balanceHidrico->parametro(19,$turno)->Total?? 0)
            <td>{{ $egreso['VOM'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['VOM'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="bg-grey" rowspan="12">Vía <br>Paren<br>teral</td>
        <td class="bg-grey" rowspan="5">Solu<br>ciones</td>
        <td>Cloruro de Sodio al 0.9%</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['NACL'][$turno] = $balanceHidrico->parametro(4,$turno)->Total?? 0)
            <td>{{ $ingreso['NACL'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['NACL'])->sum() ?: ''}}</td>

        <td colspan="2">ASPIRACIÓN</td>
        @foreach ( $turnos as $turno )
            @php($egreso['ASP'][$turno] = $balanceHidrico->parametro(20,$turno)->Total?? 0)
            <td>{{ $egreso['ASP'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['ASP'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td>Dextrosa</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['DEXT'][$turno] = $balanceHidrico->parametro(5,$turno)->Total?? 0)
            <td>{{ $ingreso['DEXT'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['DEXT'])->sum() ?: ''}}</td>

        <td class="bg-grey" rowspan="4">DRENAJE</td>
        <td>{{$balanceHidrico->parametro(21)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DRE01'][$turno] = $balanceHidrico->parametro(21,$turno)->Total?? 0)
            <td>{{ $egreso['DRE01'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DRE01'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td>{{$balanceHidrico->parametro(6)->Descripcion ?? '.'}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['SOL01'][$turno] = $balanceHidrico->parametro(6,$turno)->Total?? 0)
            <td>{{ $ingreso['SOL01'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['SOL01'])->sum() ?: ''}}</td>

        <td>{{$balanceHidrico->parametro(22)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DRE02'][$turno] = $balanceHidrico->parametro(22,$turno)->Total?? 0)
            <td>{{ $egreso['DRE02'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DRE02'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td>{{$balanceHidrico->parametro(7)->Descripcion ?? '.'}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['SOL02'][$turno] = $balanceHidrico->parametro(7,$turno)->Total?? 0)
            <td>{{ $ingreso['SOL02'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['SOL02'])->sum() ?: ''}}</td>

        <td>{{$balanceHidrico->parametro(23)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DRE03'][$turno] = $balanceHidrico->parametro(23,$turno)->Total?? 0)
            <td>{{ $egreso['DRE03'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DRE03'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td>{{$balanceHidrico->parametro(8)->Descripcion ?? '.'}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['SOL03'][$turno] = $balanceHidrico->parametro(8,$turno)->Total?? 0)
            <td>{{ $ingreso['SOL03'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['SOL03'])->sum() ?: ''}}</td>

        <td>{{$balanceHidrico->parametro(24)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DRE04'][$turno] = $balanceHidrico->parametro(24,$turno)->Total?? 0)
            <td>{{ $egreso['DRE04'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DRE04'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td class="bg-grey" rowspan="5">Hemo<br>de<br>rivados</td>
        <td>Paquete Globular</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['PG'][$turno] = $balanceHidrico->parametro(9,$turno)->Total?? 0)
            <td>{{ $ingreso['PG'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['PG'])->sum() ?: ''}}</td>

        <td class="bg-grey" rowspan="3">OTROS<br>EGRESOS</td>
        <td>{{$balanceHidrico->parametro(25)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['OE01'][$turno] = $balanceHidrico->parametro(25,$turno)->Total?? 0)
            <td>{{ $egreso['OE01'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['OE01'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td>Plasma Fresco Congelado</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['PFC'][$turno] = $balanceHidrico->parametro(10,$turno)->Total?? 0)
            <td>{{ $ingreso['PFC'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['PFC'])->sum() ?: ''}}</td>

        <td>{{$balanceHidrico->parametro(26)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['OE02'][$turno] = $balanceHidrico->parametro(26,$turno)->Total?? 0)
            <td>{{ $egreso['OE02'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['OE02'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td>{{$balanceHidrico->parametro(11)->Descripcion ?? '.'}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['HEM01'][$turno] = $balanceHidrico->parametro(11,$turno)->Total?? 0)
            <td>{{ $ingreso['HEM01'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['HEM01'])->sum() ?: ''}}</td>

        <td>{{$balanceHidrico->parametro(27)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($egreso['OE03'][$turno] = $balanceHidrico->parametro(27,$turno)->Total?? 0)
            <td>{{ $egreso['OE03'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['OE03'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td>{{$balanceHidrico->parametro(12)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['HEM02'][$turno] = $balanceHidrico->parametro(12,$turno)->Total?? 0)
            <td>{{ $ingreso['HEM02'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['HEM02'])->sum() ?: ''}}</td>

        <td class="bg-grey" rowspan="5">PÉR<br>DIDAS<br><br>INSEN<br>SIBLES</td>
        <td>Basales</td>
        @foreach ( $turnos as $turno )
            @php($egreso['BAS'][$turno] = $balanceHidrico->parametro(28,$turno)->Total?? 0)
            <td>{{ $egreso['BAS'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['BAS'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td>{{$balanceHidrico->parametro(13)->Descripcion ?? ''}}</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['HEM03'][$turno] = $balanceHidrico->parametro(13,$turno)->Total?? 0)
            <td>{{ $ingreso['HEM03'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['HEM03'])->sum() ?: ''}}</td>

        <td>Fiebre/Febrícula</td>
        @foreach ( $turnos as $turno )
            @php($egreso['FIFE'][$turno] = $balanceHidrico->parametro(29,$turno)->Total?? 0)
            <td>{{ $egreso['FIFE'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['FIFE'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td colspan="2">TRATAMIENTO</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['TRATVPA'][$turno] = $balanceHidrico->parametro(14,$turno)->Total?? 0)
            <td>{{ $ingreso['TRATVPA'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['TRATVPA'])->sum() ?: ''}}</td>

        <td>Taquipnea</td>
        @foreach ( $turnos as $turno )
            @php($egreso['TAQP'][$turno] = $balanceHidrico->parametro(30,$turno)->Total?? 0)
            <td>{{ $egreso['TAQP'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['TAQP'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td colspan="2">NUTRICIÓN</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['NUTR'][$turno] = $balanceHidrico->parametro(15,$turno)->Total?? 0)
            <td>{{ $ingreso['NUTR'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['NUTR'])->sum() ?: ''}}</td>

        <td>VM/Traqueotomía</td>
        @foreach ( $turnos as $turno )
            @php($egreso['VMTRAQ'][$turno] = $balanceHidrico->parametro(31,$turno)->Total?? 0)
            <td>{{ $egreso['VMTRAQ'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['VMTRAQ'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        <td colspan="3">AGUA DE OXIDACIÓN</td>
        @foreach ( $turnos as $turno )
            @php($ingreso['H2OX'][$turno] = $balanceHidrico->parametro(16,$turno)->Total?? 0)
            <td>{{ $ingreso['H2OX'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($ingreso['H2OX'])->sum() ?: ''}}</td>

        <td>Sudoración/Diaforesis</td>
        @foreach ( $turnos as $turno )
            @php($egreso['DIAF'][$turno] = $balanceHidrico->parametro(32,$turno)->Total?? 0)
            <td>{{ $egreso['DIAF'][$turno] ?: ''}}</td>
        @endforeach
        <td>{{collect($egreso['DIAF'])->sum() ?: ''}}</td>
    </tr>

    <tr>
        @php($ingresosT = sumarTurnos($ingreso))
        @php($totalI = $ingresosT['M'] + $ingresosT['T'] + $ingresosT['N'])
        <td colspan="3">TOTAL DE INGRESOS</td>
        <td>{{ $ingresosT['M'] }}</td>
        <td>{{ $ingresosT['T'] }}</td>
        <td>{{ $ingresosT['N'] }}</td>
        <td>{{ $totalI}}</td>

        @php($egresosT = sumarTurnos($egreso))
        @php($totalE = $egresosT['M'] + $egresosT['T'] + $egresosT['N'])
        <td colspan="2">TOTAL DE EGRESOS</td>
        <td>{{ $egresosT['M'] }}</td>
        <td>{{ $egresosT['T'] }}</td>
        <td>{{ $egresosT['N'] }}</td>
        <td>{{ $totalE }}</td>
    </tr>

    <tr>
        <td style="height: 20px" colspan="13">BALANCE = {{ $totalI - $totalE}}</td>
    </tr>
</tbody>