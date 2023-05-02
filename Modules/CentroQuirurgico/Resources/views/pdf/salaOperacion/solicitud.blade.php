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
            <td colspan="7">{{ $solicitud->servicio_text }}</td>
            <td colspan="3">
                <div>
                    <svg viewBox="0 0 200 20" style="width: 100px; height: 100px;">
                        <rect x="82" y="2" width="16" height="16" stroke="black" fill="white">
                        </rect>
                        <text x="0" y="15" font-weight="bold">EMERGENCIA</text>
                        @if ($solicitud->es_emergencia)
                            <text x="86" y="15" font-weight="bold">X</text>
                        @endif
                        <rect x="172" y="2" width="16" height="16" stroke="black" fill="white">
                        </rect>
                        <text x="110" y="15" font-weight="bold">ELECTIVA</text>
                        @if (!$solicitud->es_emergencia)
                            <text x="176" y="15" font-weight="bold">X</text>
                        @endif
                    </svg>
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="2"><strong>PACIENTE:</strong></td>
            <td colspan="7">{{ $solicitud->paciente_text }}</td>
            <td><strong>Edad</strong></td>
            <td colspan="2">{{ $solicitud->edad_text }}</td>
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
                <td colspan="5" class="title text-left">INTERVENCIONES QUIRÚRGICAS</td>
            </tr>
            <tr>
                <th width="5%">#</th>
                <th width="10%">Codigo</th>
                <th width="10%">CIE10</th>
                <th width="5%">Tipo</th>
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
                    <td class="text-center">{{ $detalle->tipo }}</td>
                    <td>{{ $detalle->Descripcion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table width="100%" class="mt-2">
        <tr>
            <td width="20%">
                <strong>CIRUJANO:</strong>
            </td>
            <td width="30%">
                {{ $solicitud->especialista_text }}
            </td>
            <td width="20%">
                <strong>ASISTENTE:</strong>
            </td>
            <td  width="30%">
                {{ $solicitud->asistente_text }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>HEMOGLOBINA:</strong>
            </td>
            <td>
                {{ $solicitud->hemoglobina }}
            </td>
            <td>
                <strong>GRUPO SANGUINEO:</strong>
            </td>
            <td>
                {{ $solicitud->grupo_sanguineo }}
                {{ $solicitud->factor_rh }}
            </td>
        </tr>
        <tr>
            <td colspan="2" rowspan="2">
                <strong>Observaciones:</strong>
                {{ $solicitud->observacion }}
            </td>
            <td>
                <strong>TIEMPO OPER:</strong>
            </td>
            <td>
                {{ $solicitud->tiempo_operatorio }}
            </td>
        </tr>
        <tr>
            <td  colspan="2">
                <svg viewBox="0 0 240 80">
                    <line x1="0" y1="47" x2="230" y2="47" stroke="black" stroke-width="1px"
                        stroke-dasharray="5,5" />
                    <text x="10" y="60">{{ $solicitud->especialista_text }}</text>
                    <text x="10" y="75">FIRMA Y SELLO</text>
                </svg>
            </td>
        </tr>
    </table>
</body>

</html>
