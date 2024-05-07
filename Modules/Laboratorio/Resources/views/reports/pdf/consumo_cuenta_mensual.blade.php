<html>

<body>

    {{-- Cabecera del reporte --}}
    <table width="100%">
        <tr>
            <td width="100%" class="text-center">
                <span class="title">CONSUMO POR CUENTA MENSUAL</span> <br>
                <span>Filtro: Por N° de cuenta(s)</span> <br>
                <span>Paciente: {!! $cabecera->paciente !!} </span> <br>
                @foreach ($cabecera->cuentas as $cuenta)
                    @php
                        $text = $cuenta;
                        if (is_object($cuenta)) {
                            $text = $cuenta->descrip_cuenta;
                        }else{
                            $text = "N° Cuenta: SN";
                        }
                    @endphp
                    <span>
                        {{ $text }}</span>
                    <br>
                @endforeach
                <span>Mes: {!! $cabecera->mes !!} </span> <br>
                <span>Tipos Financiamiento: {!! $cabecera->tiposFinancimiento  !!} </span> <br>
            </td>
        </tr>
    </table>

    {{-- Tabla del reporte --}}
    <table width="100%" class="mt-2">

        {{-- Tabla del reporte de consumo: Cabecera --}}
        <thead>
            <tr>
                <th style="border: 1px solid #000000; background: lightgrey" width="5%">CODIGO</th>
                <th style="border: 1px solid #000000; background: lightgrey" width="20%">PRODUCTO</th>
                <th style="border: 1px solid #000000; background: lightgrey" width="5%">RESULTADO</th>
                <th style="border: 1px solid #000000; background: lightgrey" width="5%">SALDO ANTERIOR</th>
                @for ($i = 6; $i < count((array) $datos[0]); $i++)
                    <th style="border: 1px solid #000000; background: lightgrey">
                        {{ str_pad($i - 5, 2, '0', STR_PAD_LEFT) }}
                    </th>
                @endfor
                <th style="border: 1px solid #000000; background: lightgrey" width="5%">TOTAL</th>
            </tr>
        </thead>

        {{-- Tabla del reporte de consumo: Cuerpo --}}
        <tbody>
            @foreach ($datos as $key => $row)
                <tr>
                    <td style="border: 1px solid #000000;">{{ $row->codigo }}</td>
                    <td style="border: 1px solid #000000;">{{ $row->Descripcion }}</td>
                    <td style="border: 1px solid #000000;"></td>
                    <td style="border: 1px solid #000000;" class="text-center">{{ $row->saldo_previo ?? '' }}</td>
                    @for ($i = 6; $i < count((array) $row); $i++)
                        <td style="border: 1px solid #000000;" class="text-center">
                            {{ (is_null($row->{$i - 5}) ? '' : $row->{$i - 5} == 0) ? '' : $row->{$i - 5} }}
                        </td>
                    @endfor
                    @php
                        $new_total = ($row->total ?? 0) + ($row->saldo_previo ?? 0);
                    @endphp
                    @endphp
                    <td style="border: 1px solid #000000;" class="text-center">{{ $new_total == 0 ? '' :  $new_total }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>

<style>
    td {
        font-size: 9px;
    }

</style>
