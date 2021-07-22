<html>

<body>

{{-- Cabecera del reporte --}}
<table width="100%">
    <tr>
        <td width="100%" class="text-center">
            <span class="title">CONSUMO POR CUENTA MENSUAL</span> <br>
            <span>Filtro: {{ $datosCabeceraReporte->filtro }}</span> <br>
            <span>Paciente: {!! $datosCabeceraReporte->paciente  !!} </span> <br>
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
        <th style="border: 1px solid #000000; background: lightgrey">00</th>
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
        <th style="border: 1px solid #000000; background: lightgrey">TOTAL GENERAL</th>
        <th style="border: 1px solid #000000; background: lightgrey">IMPORTES</th>
    </tr>
    </thead>

    {{-- Tabla del reporte de consumo: Cuerpo --}}
    @php($sumPrecioTotal = 0)
    <tbody>
    @foreach($datos as $row)
        <tr>
            <td>{{ $row->codigo }}</td>
            <td>{{ $row->denominacion }}</td>
            <td>{{ $row->{0} }}</td>
        </tr>
    @endforeach
    <tr style="background: lightgrey; border: 1px solid #000000">
        <td colspan="35" class="text-center">
            <strong>TOTAL</strong>
        </td>
        <td class="text-center">
            <strong>S/ {{ $sumPrecioTotal }}</strong>
        </td>
    </tr>
    </tbody>
</table>

</body>

</html>
