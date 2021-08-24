<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">Raz. Social</th>
            <th style="font-weight: bold;">Ser. Origen</th>
            <th style="font-weight: bold;">Ser. Destino</th>
            <th style="font-weight: bold;">Registra</th>
            <th style="font-weight: bold;">Transporta</th>
            <th style="font-weight: bold;">Recepciona</th>
            <th style="font-weight: bold;">Contenedores</th>
            <th style="font-weight: bold;">Fecha Traslado</th>
        </tr>
    </thead>
    <tbody class="border-box">
        @foreach ($movimientos as $row)
            <tr class="border-box">
                <td class="border-box" style="font-size: 10px;">{{ $row['razon_social'] }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $row['servicio_origen'] }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $row['servicio_destino'] }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $row['emp_reg'] }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $row['emp_transp'] }}</td>
                <td class="border-box" style="font-size: 10px;">{{ $row['emp_rec'] }}</td>
                <td class="border-box" style="font-size: 10px;">
                    <ul>
                        @foreach ($row['contenedores'] as $contenedor)
                            @if ($contenedor['id_tipo_contenedor'] == 1)
                                <li>{{ $contenedor['tipo'] . ' - ' . $contenedor['capacidad'] }} m<sup>3</sup>
                                    {{ $contenedor['serie'] }}</li>
                            @else
                                <li>{{ $contenedor['tipo'] . '-' . $contenedor['serie'] }}</li>
                            @endif
                        @endforeach
                    </ul>
                </td>
                <td class="border-box" style="font-size: 10px;">{{ $row['fecha_traslado'] }}
                    {{ date('h:i:s A', strtotime($row['hora_traslado'])) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
