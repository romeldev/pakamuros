@php
    $turnos = ['M','T','N'];
    $total = 0;

    $ingreso = [
    'DIET' => [],
    'HIDR' => [],
    'TRATVOE' => [],
    'NACL' => [],
    'DEXT' => [],
    'SOL01' => [],
    'SOL02' => [],
    'PG' => [],
    'PFC' => [],
    'HEM01' => [],
    'HEM02' => [],
    'TRATVPA' => [],
    'NUTR' => [],
    'H2OX' => [],
];

@endphp
<tbody>
    <tr>
        <td style="font-size: 1.2rem" colspan="7">INGRESOS</td>
        <td style="font-size: 1.2rem" colspan="6">EGRESOS</td>
    </tr>
    <tr>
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
        <td rowspan="3">Vía Oral / Enteral</td>
        <td colspan="2">DIETA</td>
        @foreach ( $turnos as $turno )
            @php
                $ingreso['DIET'][$turno] = $balanceHidrico->parametro(1,$turno)->Total?? 0;
                //$total += $valor;
            @endphp
            <td>{{ $ingreso['DIET'][$turno]}}</td>
        @endforeach
        <td>{{$ingreso['DIET']['M']+$ingreso['DIET']['T']+$ingreso['DIET']['N']}}</td>
        <td colspan="2">DIURESIS</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2">HIDRATACIÓN</td>
        @foreach ( $turnos as $turno )
            @php
                $valor = $balanceHidrico->parametro(2,$turno)->Total?? 0;
                $total += $valor;
            @endphp
            <td>{{ $valor == 0 ? '' : $valor}}</td>
        @endforeach
        <td>{{$total == 0 ? '' : $total}}</td>
        <td colspan="2">DEPOSICIÓN</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2">TRATAMIENTO</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="2">VÓMITO</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td rowspan="10">Vía <br>Paren<br>teral</td>
        <td rowspan="4">Solu<br>ciones</td>
        <td>Cloruro de Sodio al 0.9%</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="2">ASPIRACIÓN</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>Dextrosa</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td rowspan="3">DRENAJE</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>&nbsp;</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>D</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>&nbsp;</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td rowspan="4">Hemo<br>de<br>rivados</td>
        <td>Paquete Globular</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td rowspan="2">OTROS<br>EGRESOS</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>Plasma Fresco Congelado</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>&nbsp;</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td rowspan="5">PÉR<br>DIDAS<br><br>INSEN<br>SIBLES</td>
        <td>Basales</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>&nbsp;</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>Fiebre/Febrícula</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2">TRATAMIENTO</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>Taquipnea</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2">NUTRICIÓN</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>VM/Traqueotomía</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="3">AGUA DE OXIDACIÓN</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>Sudoración/Diaforesis</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="3">TOTAL DE INGRESOS</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="2">TOTAL DE EGRESOS</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
</tbody>