<html>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    {{-- <link rel="stylesheet" href="{{ asset('css/oficio.css') }}"> --}}
    {!! cssInLine('css/oficio.css') !!}

<body>
    @php
        $solicitud = needle($solicitud);
    @endphp
    <h2 class="text-center"><strong>SOLICITUD SALA DE OPERACIONES {{--N°  $solicitud->id --}}</strong></h2>
    <div style="width: 100%">
        <table width="100%" class="mt-2">
            <tr>
                <td> <span class="text-bold">FECHA CQX:</span> {{ $solicitud->FechaEstimadaQ }}</td>
                <td><span class="text-bold">N° HISTORIA:</span> {{ $solicitud->NroDocumento }}</td>
                <td><span class="text-bold">FINANCIAMIENTO:</span> {{ $solicitud->FuenteFinanciamiento }}</td>
            </tr>
            <tr>
                <td><span class="text-bold">CONS. PROCEDE:</span> {{ $solicitud->Servicio }}</td>
                <td><span class="text-bold">TIPO CIRUGÍA:</span> {{ $solicitud->TipoCirugia }}</td>
                <!--td><span class="text-bold">SIS:</span> {{ $solicitud->SIS }}</td-->
                <td><span class="text-bold">EDAD:</span> {{ $solicitud->EdadText }}</td>
            </tr>
            <tr>
                <td><span class="text-bold">PACIENTE:</span> {{ $solicitud->ApellidosNombres }}</td>
                <td><span class="text-bold">SEXO:</span> {{ $solicitud->Sexo }}</td>

            </tr>
        </table>
    </div>
    <br>
    <table width="100%">
        <thead>
            <tr class="table-border">
                <th width="5%">#</th>
                <th width="10%">CIE10</th>
                <th>DIAGNÓSTICO</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($solicitud->Diagnosticos as $detalle)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $detalle->Descripcion }}</td>
                    <td>{{ $detalle->Descripcion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <table width="100%">
        <thead>
            <tr class="table-border">
                <th width="5%">#</th>
                <th width="10%">CPMS</th>
                <th width="10%">CIE10</th>
                <th width="5%">Tipo</th>
                <th>INTERVENCIÓN QUIRÚRGICA</th>
            </tr>
        </thead>
        <tbody>
            @php
                // dd($solicitud->intervenciones[0]);
            @endphp
            @foreach ($solicitud->Intervenciones as $detalle)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $detalle->Codigo }}</td>
                    <td class="text-center">{{ $detalle->Descripcion }}</td>
                    <td class="text-center">{{ $detalle->tipo }}</td>
                    <td>{{ $detalle->Descripcion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    @if (count($solicitud->Comorbilidades) > 0)
        <table width="100%" class="mt-2">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="10%">CIE10</th>
                    <th><strong>COMORBILIDAD</strong></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($solicitud->Comorbilidades as $detalle)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $detalle->Descripcion }}</td>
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
                {{ $solicitud->Especialista }}
            </td>
            <td width="20%">
                <strong>ASISTENTE:</strong>
            </td>
            <td width="30%">
                {{ $solicitud->AsistentesText }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>HEMOGLOBINA:</strong>
            </td>
            <td>
                {{ optional($solicitud->Hemoglobina)->Resultado }}
                ({{isset($solicitud->Hemoglobina->FechaCreacion) ? \Carbon\Carbon::parse($solicitud->Hemoglobina->FechaCreacion)->format('d/m/Y H:i') : '' }})
            </td>
            <td>
                <strong>GRUPO SANGUINEO:</strong>
            </td>
            <td>
                {{ optional($solicitud->GrupoSanguineo)->Resultado }}
                {{ optional($solicitud->FactorRH)->Resultado }}
                ({{ isset($solicitud->FactorRH->FechaCreacion) ? \Carbon\Carbon::parse($solicitud->FactorRH->FechaCreacion)->format('d/m/Y H:i') : '' }})
            </td>
        </tr>
        <tr>
            <td colspan="2" rowspan="2">
                <strong>Observaciones:</strong>
                {{ $solicitud->Observacion }}
            </td>
            <td>
                <strong>TIEMPO OPER:</strong>
            </td>
            <td>
                {{ $solicitud->TiempoOperatorio }} Horas
            </td>
        </tr>

    </table>
</body>

</html>
</style>
