<table width="100%" class="mt-3">
    <tr>
        <td>
            <table width="100%">
                <thead>
                    <tr>
                        <th colspan="2">
                            RIESGO DE CARIES
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td width="40%" class="border-box">
                            Experiencia de caries
                        </td>
                        <td class="border-box">
                            {{ $riesgoCaries->exp_caries_text }}
                        </td>
                    </tr>
                    <tr>
                        <td width="40%" class="border-box">
                            Consumo de azúcares
                        </td>
                        <td class="border-box">
                            {{ $riesgoCaries->cons_azucar_text }}
                        </td>
                    </tr>
                    <tr>
                        <td width="40%" class="border-box">
                            Estado de higiene (IHOS-s)
                        </td>
                        <td class="border-box">
                            {{ $riesgoCaries->estado_higiene_text }}
                        </td>
                    </tr>
                    <tr style="background-color: rgb(161, 161, 255)">
                        <td width="40%" class="border-box" style="background-color: rgb(161, 161, 255)">
                            <b>Riesgo de Caries</b>
                        </td>
                        <td class="border-box" style="background-color: rgb(161, 161, 255)">
                            <b> {{ $riesgoCaries->nivel_riesgo_text }}</b>
                        </td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
    <tr>
        <td width="100%" class="mt-3">
            <table width="100%" class="mt-3">
                <tr>
                    <td width="40%" rowspan="9" colspan="3" class="border-box">
                        <table width="100%" class="mt-3">
                            <tr>
                                <td class="text-center">
                                    INDICE DE HIGIENE ORAL SIMPLIFICADO (IHO-S)
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    @include('pdf.consulta_externa.odonto.components.riesgoCariesSvg')
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td width="20%" rowspan="2" class="border-box text-center">
                        <b>PLACA BLANCA*</b>
                    </td>
                    <td width="20%" colspan="2" class="border-box text-center">
                        <b>PIEZAS</b>
                    </td>
                    <td width="20%" rowspan="2" class="border-box text-center">
                        <b>PLACA CALCIFICADA**</b>
                    </td>
                </tr>
                <tr>
                    <td class="border-box text-center">
                        <b>D</b>
                    </td>
                    <td class="border-box text-center">
                        <b>P</b>
                    </td>
                </tr>
                @php
                    $indiceHigOral = $riesgoCaries->indice_hig_oral;
                    $countRecords = count($indiceHigOral);
                    //dividing array in to two array
                    $table1 = array_slice($indiceHigOral, 0, $countRecords / 2 + 0.5);
                    $table2 = array_slice($indiceHigOral, $countRecords / 2 + 0.5, $countRecords);
                    $newTable = [];
                    foreach ($table1 as $key => $value) {
                        $newTable[] = [$value, $table2[$key]];
                    }
                @endphp
                @foreach ($newTable as $item)
                    <tr>
                        <td class="border-box text-center">
                            {{ $item[0]['resultado'] }}
                        </td>
                        <td class="border-box text-center">
                            {{ $item[0]['pieza'] }}
                        </td>
                        <td class="border-box text-center">
                            {{ $item[1]['pieza'] }}
                        </td>
                        <td class="border-box text-center">
                            {{ $item[1]['resultado'] }}
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="2" class="border-box text-center"><b>INDICE DE PB Y PC</b></td>
                    <td class="border-box text-center">{{ $riesgoCaries->indice_pb }}</td>
                    <td class="border-box text-center">{{ $riesgoCaries->indice_pc }}</td>
                </tr>
                <tr>
                    <td class="border-box text-center">
                        <b>IHO-S</b>
                    </td>
                    <td colspan="2" class="border-box text-center">
                        {{ $riesgoCaries->iho_s }}
                    </td>
                    <td colspan="2" class="border-box text-center">
                        <b>*APLICA A GRUPO NIÑO</b>
                    </td>
                    <td colspan="2" class="border-box text-center">
                        <b>**A PARTIR DE ADOLESCENTE</b>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
