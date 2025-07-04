<table>
    <!-- Encabezado con resumen -->
    <tr>
        <th colspan="12" style="text-align: center; font-weight: bold; font-size: 16px;">
            CORTE DE CAMAS - {{ $resumen['fecha_corte'] }}
        </th>
    </tr>
    <tr>
        <th colspan="12" style="text-align: center;">
            Realizado por: {{ $resumen['usuario_corte'] }}
        </th>
    </tr>
    <tr>
        <td colspan="12" style="text-align: center;">
            <strong>RESUMEN:&nbsp;</strong> 
            Total Camas: {{ $resumen['total_camas'] }} | 
            Disponibles: {{ $resumen['camas_disponibles'] }} | 
            Ocupadas: {{ $resumen['camas_ocupadas'] }} |
            Reservadas: {{ $resumen['camas_reservadas'] }} | 
            Necesita Limpieza: {{ $resumen['camas_limpieza'] }} | 
            Necesita Reparación: {{ $resumen['camas_reparacion'] }} |
            No Disponibles: {{ $resumen['camas_no_disponible'] }} |
            PRESTADAS: {{ $resumen['camas_prestadas'] }}
        </td>
    </tr>
    <tr>
        <td colspan="12">&nbsp;</td>
    </tr>
    
    <!-- Encabezados de columnas -->
    <tr style="background-color: #f2f2f2; font-weight: bold; height: 30px; background-color:#90d7f8 ">
        <th style="text-align: center; width: 10px; white-space: normal; word-wrap: break-word;">ID Cama</th>
        <th style="text-align: center; width: 15px; white-space: normal; word-wrap: break-word;">Código Cama</th>
        <th style="text-align: center; width: 15px; white-space: normal; word-wrap: break-word;">Estado</th>
        <th style="text-align: center; width: 15px; white-space: normal; word-wrap: break-word;">Tipo Cama</th>
        <th style="text-align: center; width: 40px; white-space: normal; word-wrap: break-word;">Ubicación Propietario</th>
        <th style="text-align: center; width: 40px; white-space: normal; word-wrap: break-word;">Ubicación Actual</th>
        <th style="text-align: center; width: 30px; white-space: normal; word-wrap: break-word;">Servicio</th>
        <th style="text-align: center; width: 35px; white-space: normal; word-wrap: break-word;">Departamento</th>
        <th style="text-align: center; width: 25px; white-space: normal; word-wrap: break-word;">Tipo Servicio</th>
        <th style="text-align: center; width: 15px; white-space: normal; word-wrap: break-word;">Prestada</th>
        <th style="text-align: center; width: 15px; white-space: normal; word-wrap: break-word;">Es Aislado</th>
        <th style="text-align: center; width: 15px; white-space: normal; word-wrap: break-word;">Con Oxígeno</th>
        <th style="text-align: center; width: 15px; white-space: normal; word-wrap: break-word;">Con Ventilador</th>
        <th style="text-align: center; width: 15px; white-space: normal; word-wrap: break-word;">Con Equipo Multi</th>
        <th style="text-align: center; width: 15px; white-space: normal; word-wrap: break-word;">Con Monitor Fetal</th>
        <th style="text-align: center; width: 15px; white-space: normal; word-wrap: break-word;">Con Bomba Infusión</th>
        <th style="text-align: center; width: 45px; white-space: normal; word-wrap: break-word;">Paciente</th>
        <th style="text-align: center; width: 65px; white-space: normal; word-wrap: break-word;">Dx</th>
    </tr>
    
    <!-- Datos -->
    @foreach($data as $item)
    <tr>
        <td style="text-align: center;">{{ $item['IdCama'] }}</td>
        <td style="text-align: center;">{{ $item['CodigoCama'] }}</td>
        <td style="text-align: center;">{{ $item['Estado'] }}</td>
        <td style="text-align: center;">{{ $item['TipoCama'] }}</td>
        <td style="text-align: center;">{{ $item['ServicioPropietario'] }}</td>
        <td style="text-align: center;">{{ $item['ServicioUbicacion'] }}</td>
        <td style="text-align: center;">{{ $item['Especialidad'] }}</td>
        <td style="text-align: center;">{{ $item['Departamento'] }}</td>
        <td style="text-align: center;">{{ $item['TipoServicio'] }}</td>
        <td style="text-align: center;">{{ $item['Prestada'] }}</td>
        <td style="text-align: center;">{{ $item['EsAislado'] }}</td>
        <td style="text-align: center;">{{ $item['ConOxigeno'] }}</td>
        <td style="text-align: center;">{{ $item['ConVentilador'] }}</td>
        <td style="text-align: center;">{{ $item['EquipoMulti'] }}</td>
        <td style="text-align: center;">{{ $item['MonitorFetal'] }}</td>
        <td style="text-align: center;">{{ $item['BombaInfusion'] }}</td>
        <td style="text-align: left;">&nbsp;{{ $item['Paciente'] }}</td>
        <td style="text-align: left;">{!! nl2br(e($item['Dx'])) !!}</td>
    </tr>
    @endforeach
</table>