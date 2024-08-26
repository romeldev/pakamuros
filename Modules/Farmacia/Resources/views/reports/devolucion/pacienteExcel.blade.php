<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type"
        content="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>KARDEX</title>
</head>

<body>
    <table width="100%">
        <tr>
            <td class="text-center" colspan="7">
                <strong><span class="font-size-10">MEDICAMENTOS INGRESADOS POR (DEVOLUCIÓNES DE
                        PACIENTES)</span>
                </strong>
            </td>
        </tr>
        <tr>
            <td class="text-center" colspan="7">
                <strong class="font-size-12">Desde: {{ $resources['filters']['fechaInicio'] }} -
                    Hasta: {{ $resources['filters']['fechaFin'] }}
                </strong>
            </td>
        </tr>
    </table>
    <table>
        <thead>
            <tr>
                <th>Personal</th>
                <th>Codigo</th>
                <th>Medicamento</th>
                <th>Cuentas</th>
                <th>Lote</th>
                <th>F.Vencimiento</th>
                <th>Cant</th>
            </tr>
        </thead>
        @php
            $grouped = $resources['records']->groupBy('idUsuario');
        @endphp
        @foreach ($grouped as $group)
            @php
                $first = $group->first();
                $detalles = collect();
                foreach ($group as $mov) {
                    foreach ($mov->detalles as $detalle) {
                        $detalle->IdCuenta = $mov->notaIngreso->idCuentaAtencion;
                        $detalles->push($detalle);
                    }
                }
                $medGrouped = $detalles->groupBy(function ($item, $key) {
                    return implode('-', [
                        $item->bien->Nombre,
                        $item->Lote,
                        $item->FechaVencimiento,
                        // $item->IdTipoSalidaBienInsumo,
                    ]);
                });
                $medGrouped = $medGrouped->sortKeys();
                // dd($medGrouped);
            @endphp
            <tbody>
                @foreach ($medGrouped as $detalles)
                    @php
                        $item = $detalles->first();
                        $cuenta = $detalles->implode('IdCuenta', ', ');
                    @endphp
                    <tr>
                        <td>{{ $first->empleado->ApellidosNombres }}</td>
                        <td>{{ $item->bien->Codigo }}</td>
                        <td>{{ $item->bien->Nombre }}</td>
                        <td>{{ $cuenta }}</td>
                        <td>{{ $item->Lote }}</td>
                        <td>{{ $item->FechaVencimiento->format('d-m-Y') }}</td>
                        <td>{{ $detalles->sum('Cantidad') }}</td>
                    </tr>
                @endforeach
            </tbody>
        @endforeach
    </table>
</body>
