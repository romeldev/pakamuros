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
            </td>
        </tr>
    </table>

    {{-- Tabla del reporte --}}
    <table width="100%" class="mt-2">

        {{-- Tabla del reporte de consumo: Cabecera --}}
        <thead>
            <tr>
                <th style="border: 1px solid #000000; background: lightgrey" width="25%">PRODUCTO</th>
                <th style="border: 1px solid #000000; background: lightgrey" width="8%">SALDO ANTERIOR</th>
                @for ($i = 5; $i < count((array) $datos[0]); $i++)
                    <th style="border: 1px solid #000000; background: lightgrey" width="2%">
                        {{ str_pad($i - 4, 2, '0', STR_PAD_LEFT) }}
                    </th>
                @endfor
                <th style="border: 1px solid #000000; background: lightgrey">TOTAL</th>
            </tr>
        </thead>

        {{-- Tabla del reporte de consumo: Cuerpo --}}
        <tbody>
            @foreach ($datos as $key => $row)
                <tr>
                    <td style="border: 1px solid #000000;">{{ $row->Descripcion }}</td>
                    <td style="border: 1px solid #000000;" class="text-center">{{ $row->saldo_previo ?? '' }}</td>
                    @for ($i = 5; $i < count((array) $row); $i++)
                        <td style="border: 1px solid #000000;" class="text-center">
                            {{ (is_null($row->{$i - 4}) ? '' : $row->{$i - 4} == 0) ? '' : $row->{$i - 4} }}
                        </td>
                    @endfor
                    <td style="border: 1px solid #000000;" class="text-center">{{ $row->total ?? '' }}</td>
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
