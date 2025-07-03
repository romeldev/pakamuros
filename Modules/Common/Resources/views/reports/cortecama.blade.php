<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Corte de Camas</title>
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
</head>
<body>
    @php
        // Calcular el resumen directamente en el blade
        $total_camas = $cama->detallesCorte->count();
        $camas_disponibles = $cama->detallesCorte->where('IdEstadoCama', '1')->count();
        $camas_ocupadas = $cama->detallesCorte->where('IdEstadoCama', '3')->count();
        $camas_reservadas = $cama->detallesCorte->where('IdEstadoCama', '2')->count();
        $camas_limpieza = $cama->detallesCorte->where('IdEstadoCama', '4')->count();
        $camas_reparacion = $cama->detallesCorte->where('IdEstadoCama', '5')->count();
        $camas_no_disponible = $cama->detallesCorte->where('IdEstadoCama', '6')->count();
    @endphp

    <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;">
        <!-- Encabezado -->
        <tr>
            <th colspan="8" style="text-align: center; padding: 10px; border: 1px solid #ddd; background-color: #000000; font-size: 16px; color: white;">
                CORTE DE CAMAS ({{ $cama->FechaCorte }})
            </th>
        </tr>
        <tr>
            <td colspan="8" style="text-align: center; padding: 8px; border: 1px solid #ddd;">
                <strong>Realizado por:</strong> {{ $cama->usuarioCorte->ApellidosNombres ?? 'N/A' }}
            </td>
        </tr>
        <tr>
            <td colspan="8" style="text-align: center; padding: 8px; border: 1px solid #ddd; background-color: #f8f9fa;">
                <strong>Resumen:</strong> 
                Total Camas: {{ $total_camas }} | 
                Disponibles: {{ $camas_disponibles }} | 
                Ocupadas: {{ $camas_ocupadas }} |
                Reservadas: {{ $camas_reservadas }} | 
                Necesita Limpieza: {{ $camas_limpieza }} | 
                Necesita Reparación: {{ $camas_reparacion }} |
                No Disponible: {{ $camas_no_disponible }}
            </td>
        </tr>
        
        <!-- Espaciado -->
        <tr><td colspan="8" style="padding: 5px;"></td></tr>
        
        <!-- Encabezados de tabla -->
        <tr style="background-color: #e9ecef; font-weight: bold;">
            <th style="text-align: center; padding: 8px; border: 1px solid #ddd;">ID Cama</th>
            <th style="text-align: center; padding: 8px; border: 1px solid #ddd;">Código</th>
            <th style="text-align: center; padding: 8px; border: 1px solid #ddd;">Estado</th>
            <th style="text-align: center; padding: 8px; border: 1px solid #ddd;">Servicio Propietario</th>
            <th style="text-align: center; padding: 8px; border: 1px solid #ddd;">Servicio Ubicación Actual</th>
            <th style="text-align: center; padding: 8px; border: 1px solid #ddd;">Es Aislado</th>
            <th style="text-align: center; padding: 8px; border: 1px solid #ddd;">Con Oxigeno</th>
            <th style="text-align: center; padding: 8px; border: 1px solid #ddd;">Con Ventilador</th>
        </tr>
        
        <!-- Filas de datos -->
        @foreach($cama->detallesCorte as $detalle)
        <tr>
            <td style="text-align: center; padding: 8px; border: 1px solid #ddd;">{{ $detalle->cama->IdCama ?? 'N/A' }}</td>
            <td style="text-align: center; padding: 8px; border: 1px solid #ddd;">{{ $detalle->cama->Codigo ?? 'N/A' }}</td>
            <td style="text-align: center; padding: 8px; border: 1px solid #ddd;">{{ $detalle->estadocama->Descripcion ?? 'N/A' }}</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $detalle->servicioCamasProp->Nombre ?? 'N/A' }}</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $detalle->servicioCamas->Nombre ?? 'N/A' }}</td>

            <td style="padding: 8px; border: 1px solid #ddd;">{{ $detalle->EsAislado ?? 'N/A' }}</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $detalle->ConOxigeno ?? 'N/A' }}</td>
            <td style="padding: 8px; border: 1px solid #ddd;">{{ $detalle->ConVentilador ?? 'N/A' }}</td>
        </tr>
        @endforeach
        
    </table>
</body>
</html>