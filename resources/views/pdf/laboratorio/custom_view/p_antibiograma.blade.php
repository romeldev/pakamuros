<html>

<body>
    <watermarkimage src="{{ public_path('img/hosp-svg.jpg') }}" alpha="0.2" size="140,80" />
    <table width="100%" class="mt-10">
        <tr width='100%'>
            <th width="100%" class="text-center title-2">
                <div class="title-2">{{$akey}}</div>
            </th>
        </tr>
        <tr width='100%'>
            <th class="border-top-bottom text-center">
                <div class="title">{{ $plantilla->Descripcion }}</div>
            </th>
        </tr>
    </table>
    @php
        $vowels = ['UROCULTIVO', '(', ')', '-'];
        $num = 0;
    @endphp
    @foreach ($plantilla->subexamenes as $ekey => $examen)
        @if ($examen->clave_e != 10124)
            <table width="100%" class="mt-10">
                <thead>
                    <tr>
                        <th colspan="2" class="sub-title text-left">
                            {{ str_replace($vowels, '', $examen->Descripcion) }}
                        </th>
                    </tr>
                    <tr>
                        @if ($examen->HoraTomaPrueba != null && $examen->FechaTomaPrueba != null && $examen->child)
                            <th class="text-left border-top-bottom">
                                <div>Fecha y hora de toma de prueba:
                                    {{ $examen->FechaTomaPrueba . '  ' . date('h:i A', strtotime($examen->HoraTomaPrueba)) }}
                                </div>
                            </th>
                        @endif
                        @if ($examen->TipoMuestra && $examen->child)
                            <th class="text-left border-top-bottom">
                                <div>Tipo de muestra:
                                    {{ $examen->TipoMuestra }}
                                </div>
                            </th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach (array_chunk($examen->pruebas->toArray(), 2) as $row)
                        <tr>
                            @foreach ($row as $col)
                                <td width="50%">{{ $col['Descripcion'] . ': ' . $col['Resultado'] }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="2">Interpretación/Comentarios: {{ $examen->Comentarios }}</td>
                    </tr>
                    @if ($examen->empleadoValido != null)
                        <tr>
                            <td class="text-left border-top-bottom">
                                <div>
                                    {{ 'VALIDADO POR: ' . $examen->empleadoValido->ApellidoPaterno . ' ' . $examen->empleadoValido->ApellidoMaterno . ' ' . $examen->empleadoValido->Nombres }}
                                </div>
                            </td>
                            <td class="text-left border-top-bottom">
                                @if ($examen->HoraValidacion != null)
                                    <div>
                                        {{ 'Fecha y hora de validación: ' . $examen->FechaValidacion . ' ' . date('h:i A', strtotime($examen->HoraValidacion)) }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endif
                    @if ($examen->empleadoVerifico != null)
                        <tr>
                            <td class="text-left border-top-bottom">
                                <div>
                                    {{ 'VERIFICADO POR: ' . $examen->empleadoVerifico->ApellidoPaterno . ' ' . $examen->empleadoVerifico->ApellidoMaterno . ' ' . $examen->empleadoVerifico->Nombres }}
                                </div>
                            </td>
                            <td class="text-left border-top-bottom">
                                @if ($examen->FechaVerificacion != null)
                                    <div>
                                        {{ 'Fecha y hora de verificación: ' . $examen->FechaVerificacion}}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        @else
            <table width="100%" class="mt-10">
                @php
                    $Allpics = $examen->pruebas->toArray();
                    $countRecords = count($Allpics);

                    //dividing array in to two array
                    $table1 = array_slice($Allpics, 0, $countRecords / 2 + 0.5);
                    $table2 = array_slice($Allpics, $countRecords / 2 + 0.5, $countRecords);
                @endphp
                <tr>
                    <td colspan="2" class="sub-title text-left">
                        {{ str_replace($vowels, '', $examen->Descripcion) }}
                    </td>
                </tr>
                <tr class="border-top-bottom">
                    @if ($examen->HoraTomaPrueba != null && $examen->FechaTomaPrueba != null && $examen->child)
                        <td class="text-left border-top-bottom" style="font-weight: bold;">
                            <div>Fecha y hora de toma de prueba:
                                {{ $examen->FechaTomaPrueba . '  ' . date('h:i A', strtotime($examen->HoraTomaPrueba)) }}
                            </div>
                        </td>
                    @endif
                    @if ($examen->TipoMuestra && $examen->child)
                        <td class="text-left border-top-bottom" style="font-weight: bold;">
                            <div>Tipo de muestra:
                                {{ $examen->TipoMuestra }}
                            </div>
                        </td>
                    @endif
                </tr>
                <tr>
                    <td width="50%">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <th class="sub-title text-left">
                                        ANTIBIOTICOS
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        S
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        I
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        R
                                    </th>
                                    <th width="15%" class="sub-title text-center">
                                        MIC
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($table1 as $t1key => $prueba1)
                                    <tr>
                                        <td class="border-bottom">
                                            {{ $prueba1['Descripcion'] }}
                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            {{ $prueba1['Resultado'] == 'SENSIBLE' ? 'X' : '' }}
                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            {{ $prueba1['Resultado'] == 'INTERMEDIO' ? 'X' : '' }}
                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            {{ $prueba1['Resultado'] == 'RESISTENTE' ? 'X' : '' }}
                                        </td>
                                        <td class="border-box">
                                            {{ $prueba1['adicional'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                    <td width="50%">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <th class="sub-title text-left">
                                        ANTIBIOTICOS
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        S
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        I
                                    </th>
                                    <th width="8%" class="sub-title text-center border-box">
                                        R
                                    </th>
                                    <th width="15%" class="sub-title text-center">
                                        MIC
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($table2 as $t2key => $prueba2)
                                    <tr>
                                        <td class="border-bottom">
                                            {{ $prueba2['Descripcion'] }}
                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            {{ $prueba2['Resultado'] == 'SENSIBLE' ? 'X' : '' }}
                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            {{ $prueba2['Resultado'] == 'INTERMEDIO' ? 'X' : '' }}
                                        </td>
                                        <td width="8%" class="aspa text-center border-box">
                                            {{ $prueba2['Resultado'] == 'RESISTENTE' ? 'X' : '' }}
                                        </td>
                                        <td class="border-box">
                                            {{ $prueba1['adicional'] }}
                                        </td>
                                    </tr>>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="title text-center">S: SENSIBLE I: INTERMEDIO R: RESISTENTE</td>
                </tr>
                <tr>
                    <td colspan="2">Interpretación/Comentarios: {{ $examen->Comentarios }}</td>
                </tr>
                @if ($examen->empleadoValido != null)
                    <tr>
                        <th class="text-left border-top-bottom">
                            <div>
                                {{ 'VALIDADO POR: ' . $examen->empleadoValido->ApellidoPaterno . ' ' . $examen->empleadoValido->ApellidoMaterno . ' ' . $examen->empleadoValido->Nombres }}
                            </div>
                        </th>
                        <th class="text-left border-top-bottom">
                            @if ($examen->HoraValidacion != null)
                                <div>
                                    {{ 'Fecha y hora de validación: ' . $examen->FechaValidacion . ' ' . date('h:i A', strtotime($examen->HoraValidacion)) }}
                                </div>
                            @endif
                        </th>
                    </tr>
                @endif
                @if ($examen->empleadoVerifico != null)
                    <tr>
                        <th class="text-left border-top-bottom">
                            <div>
                                {{ 'VERIFICADO POR: ' . $examen->empleadoVerifico->ApellidoPaterno . ' ' . $examen->empleadoVerifico->ApellidoMaterno . ' ' . $examen->empleadoVerifico->Nombres }}
                            </div>
                        </th>
                        <th class="text-left border-top-bottom">
                            @if ($examen->FechaVerificacion != null)
                                <div>
                                    {{ 'Fecha y hora de verificación: ' . $examen->FechaVerificacion}}
                                </div>
                            @endif
                        </th>
                    </tr>
                @endif
            </table>
        @endif
    @endforeach
</body>

</html>
