<html>
<body>

{{-- Cabecera del reporte --}}
<table width="100%">
    <tr>
        <td width="100%" class="text-center">
            <span class="title">CONSUMO POR CUENTA MENSUAL</span> <br>
            <span>Filtro: Por N° de cuenta(s)</span> <br>
            <span>Paciente: {!! $cabecera->cuentas[0]->descrip_paciente  !!} </span> <br>
            @foreach($cabecera->cuentas as $cuenta)
                <span>{{ $cuenta->descrip_cuenta }}</span> <br>
            @endforeach
            <span>Mes: {!! $cabecera->mes  !!} </span> <br>
            <span>Tipos Financiamiento: {!! $cabecera->tiposFinancimiento  !!} </span> <br>
{{--            <span><strong>MES: {{ $mesDescripcion }}</strong></span>--}}
        </td>
    </tr>
</table>

{{-- Tabla del reporte--}}
<table width="100%" class="mt-2">

    {{-- Tabla del reporte de consumo: Cabecera --}}
    <thead>
    <tr>
        <th style="border: 1px solid #000000; background: lightgrey">CÓDIGO</th>
        <th style="border: 1px solid #000000; background: lightgrey">PRODUCTO</th>
        <th style="border: 1px solid #000000; background: lightgrey">SALDO ANTERIOR</th>
        <th style="border: 1px solid #000000; background: lightgrey">01</th>
        <th style="border: 1px solid #000000; background: lightgrey">02</th>
        <th style="border: 1px solid #000000; background: lightgrey">03</th>
        <th style="border: 1px solid #000000; background: lightgrey">04</th>
        <th style="border: 1px solid #000000; background: lightgrey">05</th>
        <th style="border: 1px solid #000000; background: lightgrey">06</th>
        <th style="border: 1px solid #000000; background: lightgrey">07</th>
        <th style="border: 1px solid #000000; background: lightgrey">08</th>
        <th style="border: 1px solid #000000; background: lightgrey">09</th>
        <th style="border: 1px solid #000000; background: lightgrey">10</th>
        <th style="border: 1px solid #000000; background: lightgrey">11</th>
        <th style="border: 1px solid #000000; background: lightgrey">12</th>
        <th style="border: 1px solid #000000; background: lightgrey">13</th>
        <th style="border: 1px solid #000000; background: lightgrey">14</th>
        <th style="border: 1px solid #000000; background: lightgrey">15</th>
        <th style="border: 1px solid #000000; background: lightgrey">16</th>
        <th style="border: 1px solid #000000; background: lightgrey">17</th>
        <th style="border: 1px solid #000000; background: lightgrey">18</th>
        <th style="border: 1px solid #000000; background: lightgrey">19</th>
        <th style="border: 1px solid #000000; background: lightgrey">20</th>
        <th style="border: 1px solid #000000; background: lightgrey">21</th>
        <th style="border: 1px solid #000000; background: lightgrey">22</th>
        <th style="border: 1px solid #000000; background: lightgrey">23</th>
        <th style="border: 1px solid #000000; background: lightgrey">24</th>
        <th style="border: 1px solid #000000; background: lightgrey">25</th>
        <th style="border: 1px solid #000000; background: lightgrey">26</th>
        <th style="border: 1px solid #000000; background: lightgrey">27</th>
        <th style="border: 1px solid #000000; background: lightgrey">28</th>
        <th style="border: 1px solid #000000; background: lightgrey">29</th>
        <th style="border: 1px solid #000000; background: lightgrey">30</th>
        <th style="border: 1px solid #000000; background: lightgrey">31</th>
        <th style="border: 1px solid #000000; background: lightgrey">TOTAL</th>
        <th style="border: 1px solid #000000; background: lightgrey">IMPORTE</th>
    </tr>
    </thead>

    {{-- Tabla del reporte de consumo: Cuerpo --}}
    @php($sumPrecioTotal = 0)
    <tbody>
    @foreach($datos as $row)
        <tr>
            <td style="border: 1px solid #000000;">{{ $row->codigo }}</td>
            <td style="border: 1px solid #000000;">{{ $row->denominacion }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{0} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{1} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{2} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{3} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{4} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{5} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{6} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{7} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{8} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{9} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{10} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{11} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{12} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{13} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{14} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{15} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{16} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{17} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{18} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{19} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{20} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{21} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{22} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{23} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{24} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{25} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{26} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{27} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{28} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{29} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{30} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->{31} }}</td>
            <td style="border: 1px solid #000000;" class="text-center">{{ $row->cantidad_total }}</td>
            <td style="border: 1px solid #000000;" class="text-right">{{ round($row->precio_total, 3) }}</td>
        </tr>
        @php($sumPrecioTotal+=$row->precio_total)
    @endforeach
    <tr style="background: lightgrey; border: 1px solid #000000">
        <td colspan="34" class="text-center">
            <strong>TOTAL</strong>
        </td>
        <td colspan="2" class="text-center">
            <strong>S/ {{ round($sumPrecioTotal, 3) }}</strong>
        </td>
    </tr>
    </tbody>
</table>

</body>
</html>

<style>
    td{
        font-size: 9px;
    }
</style>
