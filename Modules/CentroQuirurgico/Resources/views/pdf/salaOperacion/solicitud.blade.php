<html>

<body>
    @php
        $solicitud = needle($solicitud);
    @endphp
    <h3 class="text-center"><strong>SOLICITUD SALA DE OPERACIONES N° {{ $solicitud->id }}</strong></h3>
    <div style="width: 100%">
        <svg viewBox="0 0 1900 150" preserveAspectRatio="none">
            <style>
                .font-bold {
                    font-weight: bold;
                }
            </style>
            <rect id="check" x="1130" y="45" width="50" height="40" stroke="black" fill="white" />
            <use xlink:href="#check" transform="translate(250 0)" />
            <use xlink:href="#check" transform="translate(630 0)" />
            <text>
                <tspan y="30" font-size="30" font-weight="bold">FECHA CQX:</tspan>
                <tspan x="600" y="30" font-size="30" font-weight="bold">N°ARCHIVO:</tspan>
                <tspan x="1300" y="30" font-size="30" font-weight="bold">SIS:</tspan>
                <tspan x="0" y="80" font-size="30" font-weight="bold">SERV.PROCEDE:</tspan>
                <tspan x="900" y="80" font-size="30" font-weight="bold">EMERGENCIA:</tspan>
                <tspan x="1200" y="80" font-size="30" font-weight="bold">ELECTIVA:</tspan>
                <tspan x="1450" y="80" font-size="30" font-weight="bold">CIRUGIA DIA/PROC:</tspan>
                <tspan x="0" y="130" font-size="30" font-weight="bold">PACIENTE:</tspan>
                <tspan x="1300" y="130" font-size="30" font-weight="bold">EDAD:</tspan>
            </text>
            <text>
                <tspan x="250" y="30" font-size="30">{{ $solicitud->fecha_estimada_qx_fmt }}</tspan>
                <tspan x="800" y="30" font-size="30">{{ $solicitud->NroHistoriaClinica }}</tspan>
                <tspan x="1400" y="30" font-size="30">{{ optional($solicitud->seguroSis)->SisText }}
                </tspan>
                <tspan x="250" y="80" font-size="30">{{ $solicitud->servicio_text }}</tspan>
                @if ($solicitud->es_emergencia)
                    <tspan x="1140" y="80" font-size="30" font-weight="bold">X</tspan>
                @endif
                @if ($solicitud->es_emergencia !== null && !$solicitud->es_emergencia)
                    <tspan x="1395" y="80" font-size="30" font-weight="bold">X</tspan>
                @endif
                @if ($solicitud->es_emergencia === null)
                    <tspan x="1775" y="80" font-size="30" font-weight="bold">X</tspan>
                @endif
                <tspan x="250" y="130" font-size="30">{{ $solicitud->paciente_text }}</tspan>
                <tspan x="1400" y="130" font-size="30">{{ $solicitud->edad_text }}</tspan>
            </text>
        </svg>
    </div>
    <table width="100%" class="mt-2">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="10%">CIE10</th>
                <th>DIAGNOSTICO</th>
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
                <th width="5%">#</th>
                <th width="10%">Codigo</th>
                <th width="10%">CIE10</th>
                <th width="5%">Tipo</th>
                <th>INTERVENCIÓN QUIRÚRGICA</th>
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
    @if (count($solicitud->comorbilidades) > 0)
        <table width="100%" class="mt-2">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="10%">CIE10</th>
                    <th><strong>COMORBILIDAD</strong></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($solicitud->comorbilidades as $detalle)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $detalle->CodigoCIE10 }}</td>
                        <td>{{ $detalle->Descripcion }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif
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
            <td width="30%">
                {{ $solicitud->asistentes_text }}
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
            <td colspan="2">
                <svg viewBox="0 0 240 80">
                    <line x1="0" y1="47" x2="230" y2="47" stroke="black"
                        stroke-width="1px" stroke-dasharray="5,5" />
                    <text x="10" y="60">{{ $solicitud->usuario_text }}</text>
                    <text x="10" y="75">FIRMA Y SELLO</text>
                </svg>
            </td>
        </tr>
    </table>
</body>

</html>
<style>
    svg {
        top: 0;
        left: 0;
        bottom: 0;
        width: 62rem;
        height: 87rem;
    }
</style>
