<html>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">

<body>
    @php
        $orden = needle($solicitud);
    @endphp
    <table width="100%">
        <tr>
            <td colspan="6" class="title text-center"> <strong> SOLICITUD DE HOSPITALIZACIÓN </strong></td>
        </tr>
        <tr>
            <td width="14%"><strong>PACIENTE:</strong></td>
            <td colspan="3">{{ $orden->Paciente }}</td>
            <td width="15%"><strong>N° HISTORIA CLÍNICA:</strong></td>
            <td width="15%">{{ $orden->NroDocumento }}</td>
        </tr>
        <tr>
            <td><strong>DOMICILIO:</strong></td>
            <td colspan="3"> {{ $orden->DireccionDomicilio }}</td>
            <td><strong>EDAD:</strong></td>
            <td> {{ $orden->EdadText }}</td>
        </tr>
        <tr>
            <td><strong>CONS. ORIGEN:</strong></td>
            <td colspan="3">{{ $orden->Servicio }}</td>
            <td><strong>SEXO:</strong></td>
            <td>{{ $orden->Sexo }}</td>
        </tr>
        <tr>
            <td><strong>CONS. DESTINO:</strong></td>
            <td colspan="3"> {{ $orden->ServDest }} </td>
            <td><strong>FINANCIAMIENTO:</strong></td>
            <td>{{ $orden->FuenteFinanciamiento }}</td>
        </tr>
        <tr>
            <td><strong>FECHA HOSP.:</strong></td>
            <td colspan="3">{{ $orden->HospDate ? \Carbon\Carbon::parse($orden->HospDate)->format('d/m/Y H:i') : '' }}</td>
            <td><strong>FECHA CIRUGIA:</strong></td>
            <td>{{ $orden->FechaEstimadaQx ? \Carbon\Carbon::parse($orden->FechaEstimadaQx)->format('d/m/Y') : '' }}</td>
        </tr>
        <tr>
            <td><strong>RESPONSABLE:</strong></td>
            <td colspan="3"> {{ $orden->Apoderado }} </td>
            <td><strong>TELEFONO:</strong></td>
            <td> {{ $orden->TelefonoApoderado }} </td>
        </tr>
    </table>
    <br>
    <table width="100%">
        <thead>
            <tr>
                <td colspan="3" class="title text-left text-bold">DIAGNOSTICOS</td>
            </tr>
            <tr class="table-border">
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
    <!--table width="100%">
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
    </table-->
</body>

</html>
