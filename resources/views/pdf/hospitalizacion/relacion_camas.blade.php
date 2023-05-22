<html>

<body>
{{-- Cabecera del reporte --}}
<table width="100%">
    <tr>
        <td width="100%" class="text-center">
            <span class="title">RELACIÓN DE CAMAS POR SERVICIO PROPIETARIO</span> <br>
        </td>
    </tr>
</table>

<p class="text-justify">Las camas han sido configuradas de tal manera que pertenencen a un ambiente/servicio determinado. Por necesidad es posible que un paciente de un servicio(ej: traumatología) ocupe cama de otro servicio(ejemplo: Urología). En ese sentido, la cama seguirá mostrándose en el ambiente Traumatología pero en servicio ingreso indicará Urología.</p>

@php($totalCamasFisicasDisponibles    = 0)
@php($totalCamasFisicasOcupadas       = 0)
@php($totalCamasVirtualesDisponibles  = 0)
@php($totalCamasVirtualesOcupadas     = 0)

@foreach($datos as $ambiente => $filas)
    {{-- Definir variable indicadores --}}
    @php($camasFisicasDisponibles    = 0)
    @php($camasVirtualesDisponibles    = 0)
    @php($camasFisicasOcupadas       = 0)
    @php($camasVirtualesOcupadas       = 0)

    <h5><strong>AMBIENTE:</strong> {{$ambiente}}</h5>

    <table width="100%" class="mt-1 borde">
        <thead>
        <tr style="background: lightgrey">
            <th>COD. CAMA</th>
            <th>N° FÍSICO</th>
            <th>ESTADO</th>
            <th>AP. PATERNO</th>
            <th>AP. MATERNO</th>
            <th>1ER NOMBRE</th>
            <th>2NDO NOMBRE</th>
            <th>SERV. INGRESO</th>
            <th>F.HORA INGRESO</th>
            <th>N° HC</th>
        </tr>
        </thead>

        <tbody>
        @foreach($filas as $fila)
            {{-- Mostrar indicadores --}}
            <?php
                if($fila->EsVirtual == 0)
                {
                    $camasFisicasDisponibles    += $fila->Estado == "Disponible"?1:0;
                    $camasFisicasOcupadas       += $fila->Estado == "Ocupada"?1:0;
                }
                else
                {
                    $camasVirtualesDisponibles    += $fila->Estado == "Disponible"?1:0;
                    $camasVirtualesOcupadas       += $fila->Estado == "Ocupada"?1:0;
                }
            ?>
            <tr>
                <td>{{ $fila->CodCama }}</td>
                <td>{{ $fila->CodigoFisico }}</td>
                <td>{{ $fila->Estado }}</td>
                <td>{{ $fila->ApellidoPaterno }}</td>
                <td>{{ $fila->ApellidoMaterno }}</td>
                <td>{{ $fila->PrimerNombre }}</td>
                <td>{{ $fila->SegundoNombre }}</td>
                <td>{{ $fila->ServicioIngreso }}</td>
                <td>{{ ($fila->FechaIngreso)?(new \Carbon\Carbon($fila->FechaIngreso))->format('d-m-Y').' '.$fila->HoraIngreso:'' }}</td>
                <td>{{ $fila->NroHistoriaClinica }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{--Incrementar estadística de totales--}}
    @php($totalCamasFisicasDisponibles   += $camasFisicasDisponibles )
    @php($totalCamasFisicasOcupadas      += $camasFisicasOcupadas)
    @php($totalCamasVirtualesDisponibles   += $camasVirtualesDisponibles )
    @php($totalCamasVirtualesOcupadas      += $camasVirtualesOcupadas)

    <p>Camas físicas disponibles: {{ $camasFisicasDisponibles }} | Camas físicas ocupadas: {{ $camasFisicasOcupadas }} | Total de
        camas: {{ $camasFisicasDisponibles + $camasFisicasOcupadas }}</p>
@endforeach

{{-- Mostrar estadísticas generales del reporte --}}
<table width="100%" class="borde">
    <thead>
    <tr>
        <th colspan="2">Estadísticas generales del reporte</th>
    </tr>
    <tr>
        <th>Indicador</th>
        <th>Valor</th>
    </tr>
    </thead>

    <tbody>
    <tr>
        <td>Camas físicas disponibles</td>
        <td>
            {{ $totalCamasFisicasDisponibles }}
        </td>
    </tr>

    <tr>
        <td>Camas físicas ocupadas</td>
        <td>{{ $totalCamasFisicasOcupadas }}</td>
    </tr>
    </tbody>
</table>

</body>

<style>


</style>

</html>
