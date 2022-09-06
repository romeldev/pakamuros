<html>

<body>
    @php
        $orden = needle($orden);
    @endphp
    <table width="100%">
        <tr>
            <td colspan="6" class="title text-center"> <strong> SOLICITUD DE HOSPITALIZACIÓN DE CONSULTA EXTERNA A LOS
                    SERVICIOS DE ASISTENCIAL Y EMERGENCIA </strong></td>
        </tr>
        <tr>
            <td colspan="4">PACIENTE: {{ $orden->paciente_text }}</td>
            <td colspan="2">{{ $orden->doc_text . ': ' . $orden->NroDocumento }}</td>
        </tr>
        <tr>
            <td colspan="4">DIRECCION DOMICILIO: {{ $orden->DireccionDomicilio }}</td>
            <td colspan="2">EDAD: {{$orden->edad_text}}</td>
        </tr>
        <tr>
            <td colspan="4">SERVICIO: {{ $orden->servicio_text }}</td>
            <td colspan="2">CAMA: {{ $orden->cama }}</td>
        </tr>
        <tr>
            <td colspan="2">FECHA HOSP.: {{ $orden->fecha_hospitalizacion }}</td>
            <td colspan="2">HORA HOSP.: {{ $orden->hora_hospitalizacion }}</td>
            <td colspan="2">FECHA CIRUGIA: {{ $orden->fecha_estimada_qx }}</td>
        </tr>
        <tr>
            <td colspan="4">
                APODERADO: {{ $orden->apoderado }}
            </td>
            <td colspan="2">
                TELEFONO: {{ $orden->telefono_apoderado }}
            </td>
        </tr>
    </table>
    <table width="100%">
        <thead>
            <tr>
                <td colspan="3" class="title text-left">DIAGNOSTICOS</td>
            </tr>
            <tr>
                <th width="5%">#</th>
                <th width="10%">CIE10</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orden->diagnosticos as $detalle)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $detalle->diagnostico->CodigoCIE10 }}</td>
                    <td>{{ $detalle->diagnostico->Descripcion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table width="100%">
        <tr>
            <td width="60%" class="height-45"></td>
            <td width="30%" ></td>
        </tr>
        <tr>
            <td></td>
            <td class="border-top dotted text-center">{{$orden->especialista_text}}</td>
        </tr>
        <tr>
            <td></td>
            <td class="text-center">FIRMA Y SELLO</td>
        </tr>
    </table>
</body>

</html>
