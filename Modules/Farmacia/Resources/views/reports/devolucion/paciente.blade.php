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
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">

<body>
    <header>
        <table width="100%">
            <tr>
                <td class="text-center">
                    <strong><span class="font-size-10">DEVOLUCIONES DE MEDICAMENTOS POR PACIENTES</span></strong> <br>
                    <strong class="font-size-12">{{ $filtros['fechaInicio'] }} - {{ $filtros['fechaFin'] }}</strong>
                    <br>
                </td>
            </tr>
        </table>
    </header>
    @php
        $grouped = $data->groupBy('idUsuario');
        // dd($grouped);
    @endphp
    @foreach ($grouped as $group)
        @php
            $first = $group->first();
            $detalles = collect();
            foreach ($group as $mov) {
                foreach ($mov->detalles as $detalle) {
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
        <div>
            <br>
            <strong>{{ $first->empleado->ApellidosNombres }}</strong>
            <hr>
            <table>
                <thead>
                    <tr>
                        <th>Medicamento</th>
                        <th width="10%">Lote</th>
                        <th width="10%">F.Vencimiento</th>
                        <th width="3%">Cant</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($medGrouped as $detalles)
                        @php
                            $item = $detalles->first();
                        @endphp
                        <tr>
                            <td>{{ $item->bien->Nombre }}</td>
                            <td>{{ $item->Lote }}</td>
                            <td>{{ $item->FechaVencimiento->format('d-m-Y') }}</td>
                            <td>{{ $detalles->sum('Cantidad') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</body>
<style>
    table th {
        border: 1px solid #ddd;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 2px;
        text-align: left;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }
</style>
