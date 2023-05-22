<html>

<body>
<table width="100%">
    <tr>
        <td width="100%" class="text-center">
            <span class="title">REPORTE DE CONSUMO POR PACIENTE (POR PERFIL) </span> <br>
            <span>Filtro: {{ $datosCabeceraReporte->filtro }}</span> <br>
            <span>Paciente: {!! $datosCabeceraReporte->paciente  !!} </span> <br>
        </td>
    </tr>
</table>

{{-- Tabla del reporte--}}
<table width="100%" class="mt-2">

    {{-- Tabla del reporte de consumo: Cabecera --}}
    <thead>
    <tr>
            <th style="border: 1px solid #000000; background: lightgrey">PAQUETE</th>
            <th style="border: 1px solid #000000; background: lightgrey">CÓDIGO</th>
            <th style="border: 1px solid #000000; background: lightgrey">PRODUCTO</th>
            <th style="border: 1px solid #000000; background: lightgrey">CANT. PAQUETE</th>
            <th style="border: 1px solid #000000; background: lightgrey">CANT. CONSUMO</th>
            <th style="border: 1px solid #000000; background: lightgrey">CANT. DIFERENCIA</th>
    </tr>
    </thead>

    {{-- Tabla del reporte de consumo: Cuerpo --}}
    <tbody>
    @foreach($listadoPerfil as $row)
        <tr>
            <td style="border: 1px solid #000000" width="100px" class="text-center"> {{ $row->descrip_paquete }} </td>
            <td style="border: 1px solid #000000" width="60px" class="text-center"> {{ $row->codigo }} </td>
            <td style="border: 1px solid #000000" width="500px" class="text-left"> {{ $row->denominacion }} </td>
            <td style="border: 1px solid #000000" class="text-right"> {{ $row->cant_paquete }} </td>
            <td style="border: 1px solid #000000" class="text-right"> {{ $row->cant_consumo }} </td>
            <td style="border: 1px solid #000000" class="text-right"> {{ $row->cant_diferencia }} </td>
        </tr>
    @endforeach
    </tbody>
</table>

</body>

</html>
