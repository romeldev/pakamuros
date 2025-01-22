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
            <td width="14%"><strong>PACIENTE:</strong></td>
            <td colspan="3">{{ $orden->Paciente }}</td>
            <td width="15%"><strong>{{ $orden->TipoIdentidad }}:</strong></td>
            <td width="15%">{{ $orden->NroDocumento }}</td>
        </tr>
        <tr>
            <td><strong>DIR.DOMICILIO:</strong></td>
            <td colspan="3"> {{ $orden->DireccionDomicilio }}</td>
            <td><strong>EDAD:</strong></td>
            <td> {{ $orden->EdadText }}</td>
        </tr>
        <tr>
            <td><strong>SERV.ORIGEN:</strong></td>
            <td colspan="5">{{ $orden->Servicio }}</td>
        </tr>
        <tr>
            <td><strong>SERV.DESTINO:</strong></td>
            <td colspan="5"> {{ $orden->ServDest }} </td>
        </tr>
        <tr>
            <td><strong>FECHA HOSP.:</strong></td>
            <td colspan="3">{{ $orden->HospDate }}</td>
            <td><strong>FECHA CIRUGIA:</strong></td>
            <td>{{ $orden->FechaEstimadaQx }}</td>
        </tr>
        <tr>
            <td><strong>APODERADO:</strong></td>
            <td colspan="3"> {{ $orden->Apoderado }} </td>
            <td><strong>TELEFONO:</strong></td>
            <td> {{ $orden->TelefonoApoderado }} </td>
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
            @foreach ($orden->Diagnosticos as $detalle)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $detalle->CodigoCIE10 }}</td>
                    <td>{{ $detalle->Descripcion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table width="100%">
        <tr>
            <td width="60%" class="height-45"></td>
            <td width="30%"></td>
        </tr>
        <tr>
            <td></td>
            <td class="border-top dotted text-center">{{ $orden->Especialista }}</td>
        </tr>
        <tr>
            <td></td>
            <td class="text-center">FIRMA Y SELLO</td>
        </tr>
    </table>
</body>

</html>
