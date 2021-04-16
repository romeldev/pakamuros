<html>

<body>
    <watermarkimage src="{{ public_path('img/hosp-svg.jpg') }}" alpha="0.2" size="140,80" />
    <table width="100%" class="mt-10">
        @if ($num === 0)
            <tr width='100%'>
                <th width="100%" class="text-center title-2">
                    <div class="title-2">{{ $akey }}</div>
                </th>
            </tr>
        @endif
        @if ($plantilla->child)
            <tr width='100%'>
                <th class="border-top-bottom text-center">
                    <div class="title">{{ $plantilla->Descripcion }}</div>
                </th>
            </tr>
        @else
            <tr width='100%'>
                <th class="border-top-bottom text-center">
                    <div class="title-3">{{ $plantilla->Descripcion }}</div>
                </th>
            </tr>
        @endif
    </table>
    @php
        $vowels = ['UROCULTIVO', '(', ')', '-'];
        $num = 0;
        $paciente = App\Models\Paciente::parametros($orden->IdOrdenLaboratorio);
    @endphp
    <table class="mt-10" style="border: none!important;" width="100%">
        <thead>
            <tr>
                @if ($plantilla->HoraTomaPrueba != null && $plantilla->FechaTomaPrueba != null && $plantilla->child)
                    <th colspan="2" class="border-top-bottom text-left">
                        <div>Fecha y hora de toma de prueba:
                            {{ $plantilla->FechaTomaPrueba . '  ' . date('h:i A', strtotime($plantilla->HoraTomaPrueba)) }}
                        </div>
                    </th>
                @endif
                @if ($plantilla->TipoMuestra && $plantilla->child)
                    <th colspan="2" class="border-top-bottom text-left">
                        <div>Tipo de muestra:
                            {{ $plantilla->TipoMuestra }}
                        </div>
                    </th>
                @endif
            </tr>
            @if ($plantilla->child)
                <tr class="border-box">
                    <th class="border-box text-left" width="25%">Descripción</th>
                    <th colspan="3" class="border-box text-left">Resultado</th>
                </tr>
            @endif
        </thead>
        @if ($plantilla->child)
            <tbody class="with-border">
                @foreach ($plantilla->pruebas as $prueba)
                    <tr class="{{ $prueba->validarResultado($paciente) }} border-box">
                        <td class="border-box text-left">{{ $prueba->Descripcion }}</td>
                        <td colspan="3" class="border-box text-left">{{ $prueba->Resultado }}</td>
                    </tr>
                @endforeach
                @if ($plantilla->child)
                    <tr class="border-box text-left">
                        <td class="border-box text-left">
                            Interpretación/Comentarios:
                        </td>
                        <td colspan="3" class="border-box text-left wrap">
                            {{ $plantilla->Comentarios }}
                        </td>
                    </tr>
                @endif
                @if ($plantilla->empleadoValido != null)
                    <tr>
                        <th colspan="2" class="border-top-bottom text-left">
                            <div>
                                {{ 'VALIDADO POR: ' . $plantilla->empleadoValido->ApellidoPaterno . ' ' . $plantilla->empleadoValido->ApellidoMaterno . ' ' . $plantilla->empleadoValido->Nombres }}
                            </div>
                        </th>
                        <th colspan="2" class="border-top-bottom text-left">
                            @if ($plantilla->HoraValidacion != null)
                                <div>
                                    {{ 'Validado el: ' . $plantilla->FechaValidacion . ' ' . date('h:i A', strtotime($plantilla->HoraValidacion)) }}
                                </div>
                            @endif
                        </th>
                    </tr>
                @endif
                @if ($plantilla->empleadoVerifico != null)
                    <tr>
                        <th colspan="2" class="border-top-bottom text-left">
                            <div>
                                {{ 'VERIFICADO POR: ' . $plantilla->empleadoVerifico->ApellidoPaterno . ' ' . $plantilla->empleadoVerifico->ApellidoMaterno . ' ' . $plantilla->empleadoVerifico->Nombres }}
                            </div>
                        </th>
                        <th colspan="2" class="border-top-bottom text-left">
                            @if ($plantilla->FechaVerificacion != null)
                                <div>
                                    {{ 'VERIFICADO EL: ' . $plantilla->FechaVerificacion}}
                                </div>
                            @endif
                        </th>
                    </tr>
                @endif
            </tbody>
        @else
            @php
                $subExamenes = $plantilla->subexamenes;
            @endphp
            @foreach ($subExamenes as $subexamen)
                <tr>
                    <th colspan="4">
                        <table width='100%' class="table-unbreaker">
                            <thead>
                                <tr width='100%'>
                                    <th colspan="4" class="border-top-bottom text-center">
                                        <div class="title">{{ $subexamen->Descripcion }}</div>
                                    </th>
                                </tr>
                                <tr>
                                    @if ($subexamen->HoraTomaPrueba != null && $subexamen->FechaTomaPrueba != null && $subexamen->child)
                                        <th colspan="2" class="border-top-bottom  text-left">
                                            <div>Fecha y hora de toma de prueba:
                                                {{ $subexamen->FechaTomaPrueba . '  ' . date('h:i A', strtotime($subexamen->HoraTomaPrueba)) }}
                                            </div>
                                        </th>
                                    @endif
                                    @if ($subexamen->TipoMuestra && $subexamen->child)
                                        <th colspan="2" class="border-top-bottom  text-left">
                                            <div>Tipo de muestra:
                                                {{ $subexamen->TipoMuestra }}
                                            </div>
                                        </th>
                                    @endif
                                </tr>
                                @if ($subexamen->child)
                                    <tr class="border-box">
                                        <th class="border-box" width="25%">Descripción</th>
                                        <th colspan="3" class="border-box">Resultado</th>
                                    </tr>
                                @endif
                            </thead>
                            <tbody class="border-box">
                                @foreach ($subexamen->pruebas as $prueba)
                                    <tr class="{{ $prueba->validarResultado($paciente) }} border-box">
                                        <td class="border-box">{{ $prueba->Descripcion }}</td>
                                        <td colspan="3" class="border-box">{{ $prueba->Resultado }}</td>
                                        </td>
                                    </tr>
                                @endforeach
                                @if ($subexamen->child)
                                    <tr class="border-box">
                                        <td class="border-box">
                                            Interpretación/Comentarios:
                                        </td>
                                        <td colspan="3" class="border-box wrap">
                                            {{ $subexamen->Comentarios }}
                                        </td>
                                    </tr>
                                @endif
                                @if ($subexamen->empleadoValido != null)
                                    <tr>
                                        <th colspan="2" class="border-top-bottom  text-left">
                                            <div>
                                                {{ 'VALIDADO POR: ' . $subexamen->empleadoValido->ApellidoPaterno . ' ' . $subexamen->empleadoValido->ApellidoMaterno . ' ' . $subexamen->empleadoValido->Nombres }}
                                            </div>
                                        </th>
                                        <th colspan="2" class="border-top-bottom  text-left">
                                            @if ($subexamen->HoraValidacion != null)
                                                <div>
                                                    {{ 'Validado el: ' . $subexamen->FechaValidacion . ' ' . date('h:i A', strtotime($subexamen->HoraValidacion)) }}
                                                </div>
                                            @endif
                                        </th>
                                    </tr>
                                @endif
                                @if ($subexamen->empleadoVerifico != null)
                                    <tr>
                                        <th colspan="2" class="border-top-bottom  text-left">
                                            <div>
                                                {{ 'VERIFICADO POR: ' . $subexamen->empleadoVerifico->ApellidoPaterno . ' ' . $subexamen->empleadoVerifico->ApellidoMaterno . ' ' . $subexamen->empleadoVerifico->Nombres }}
                                            </div>
                                        </th>
                                        <th colspan="2" class="border-top-bottom  text-left">
                                            @if ($subexamen->FechaVerificacion != null)
                                                <div>
                                                    {{ 'VERIFICADO EL: ' . $subexamen->FechaVerificacion}}
                                                </div>
                                            @endif
                                        </th>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </th>
                </tr>
            @endforeach
        @endif
    </table>
</body>

</html>
