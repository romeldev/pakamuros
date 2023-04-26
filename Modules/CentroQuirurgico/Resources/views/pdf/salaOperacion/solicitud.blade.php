<html>

<body>
    @php
        $solicitud = needle($solicitud);
    @endphp
    <table width="100%">
        <tr>
            <td colspan="12" class="title text-center"> <strong> SOLICITUD SALA DE OPERACIONES </strong></td>
        </tr>
        <tr>
            <td colspan="2" width="20%"><strong>FECHA CQX:</strong></td>
            <td colspan="2" width="20%">{{ $solicitud->fecha_estimada_qx }}</td>
            <td width="10%"></td>
            <td width="10%"></td>
            <td width="10%"><strong>H.C:</strong></td>
            <td width="10%">{{ $solicitud->NroHistoriaClinica }}</td>
            <td width="10%"></td>
            <td width="10%"><strong>SIS:</strong></td>
            <td colspan="2" width="20%">{{ optional($solicitud->seguroSis)->SisText }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>SERV.PROCED:</strong></td>
            <td colspan="10">{{ $solicitud->servicio_text }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>PACIENTE:</strong></td>
            <td colspan="7">{{ $solicitud->paciente_text }}</td>
            <td><strong>EDAD:</strong></td>
            <td colspan="2">{{ $solicitud->edad_text }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>EMERGENCIA:</strong></td>
            <td width="5%" class="border-box text-center">
                @if ($solicitud->es_emergencia)
                    <strong>X</strong>
                @endif
            </td>
            <td colspan="2"><strong>ELECTIVA:</strong></td>
            <td width="5%" class="border-box text-center">
                @if (!$solicitud->es_emergencia)
                    <strong>X</strong>
                @endif
            </td>
            <td colspan="6"></td>
        </tr>
    </table>
    <table width="100%" class="mt-2">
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
            @foreach ($solicitud->diagnosticos as $detalle)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $detalle->CodigoCIE10 }}</td>
                    <td>{{ $detalle->Descripcion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table width="100%" class="mt-2">
        <thead>
            <tr>
                <td colspan="4" class="title text-left">INTERVENCIONES QUIRÚRGICAS</td>
            </tr>
            <tr>
                <th width="5%">#</th>
                <th width="10%">Codigo</th>
                <th width="10%">CIE10</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            @php
                // dd($solicitud->intervenciones[0]);
            @endphp
            @foreach ($solicitud->intervenciones as $detalle)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $detalle->Codigo }}</td>
                    <td class="text-center">{{ $detalle->CodigoCIE10 }}</td>
                    <td>{{ $detalle->Descripcion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table width="100%" class="mt-2">
        <tr>
            <td width="20%">
                <strong>TIEMPO OPER:</strong>
            </td>
            <td colspan="3">
                {{ $solicitud->tiempo_operatorio }}
            </td>
        </tr>
        <tr>
            <td width="20%">
                <strong>CIRUJANO:</strong>
            </td>
            <td>
                {{ $solicitud->especialista_text }}
            </td>
            <td width="20%">
                <strong>ASISTENTE:</strong>
            </td>
            <td>
                {{ $solicitud->asistente_text }}
            </td>
        </tr>
        <tr>
            <td width="20%">
                <strong>HEMOGLOBINA:</strong>
            </td>
            <td>
                {{ $solicitud->hemoglobina }}
            </td>
            <td width="20%">
                <strong>GRUPO SANGUINEO:</strong>
            </td>
            <td>
                {{ $solicitud->grupo_sanguineo }}
                {{ $solicitud->factor_rh }}
            </td>
        </tr>
        <tr>
            <td width="20%">
                <strong>OBSERVACIONES:</strong>
            </td>
            <td colspan="3">
                {{ $solicitud->observaciones }}
            </td>
        </tr>
    </table>
    <table width="100%">
        <tr>
            <td width="60%" class="height-45"></td>
            <td width="30%"></td>
        </tr>
        <tr>
            <td></td>
            <td class="border-top dotted text-center">{{ $solicitud->especialista_text }}</td>
        </tr>
        <tr>
            <td></td>
            <td class="text-center">FIRMA Y SELLO</td>
        </tr>
    </table>
</body>

</html>
