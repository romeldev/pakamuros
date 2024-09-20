<!DOCTYPE html>
<html lang="es">

<body>
    <!--<watermarkimage src="{{ public_path('img/hosp-svg.jpg') }}" alpha="0.1" size="140,80" />-->
    @php
        $num = 0;
        $area = null;
        $paciente = App\Models\Paciente::parametros($orden->IdOrdenLaboratorio);
    @endphp
    @foreach ($items as $key => $examenes)
        @foreach ($examenes as $examen)
            @php
                if ($area === $key) {
                    $num++;
                } else {
                    $num = 0;
                }
                if ($area === null) {
                    $area = $key;
                } elseif ($area != $key) {
                    $area = $key;
                }
            @endphp
            <table class="mt-10" style="border: none!important;" width="100%">
                <thead>
                    @if ($num === 0)
                        <tr width='100%'>
                            <th colspan="4" width="100%" class="text-center title-2">
                                <div class="title-2">{{ $key }}</div>
                            </th>
                        </tr>
                    @endif
                    @if ($examen->child)
                        <tr width='100%'>
                            <th colspan="4" class="border-top-bottom text-center">
                                <div class="title">{{ $examen->Descripcion }}</div>
                            </th>
                        </tr>
                    @else
                        <tr width='100%'>
                            <th colspan="4" class="border-top-bottom text-center">
                                <div class="title-3">{{ $examen->Descripcion }}</div>
                            </th>
                        </tr>
                    @endif
                    <tr>
                        <th colspan="2" class="border-top-bottom text-left">
                            <div>Fecha y hora de toma de prueba:
                                @if ($examen->FechaTomaPrueba && $examen->child)
                                    {{ $examen->FechaTomaPrueba }}
                                @endif
                                @if ($examen->HoraTomaPrueba && $examen->child)
                                    {{ date('h:i A', strtotime($examen->HoraTomaPrueba)) }}
                                @endif
                            </div>
                        </th>
                        @if ($examen->TipoMuestra && $examen->child)
                            <th colspan="2" class="border-top-bottom text-left">
                                <div>Tipo de muestra:
                                    {{ $examen->TipoMuestra }}
                                </div>
                            </th>
                        @endif
                    </tr>
                    @if ($examen->child)
                        <tr class="border-box">
                            <th class="border-box text-left" width="25%">Descripción</th>
                            <th class="border-box text-left">Resultado</th>
                            <th class="border-box text-left">Medida</th>
                            <th width='25%' class="border-box text-left">Valor Ref.</th>
                        </tr>
                    @endif
                </thead>
                @if ($examen->child)
                    <tbody class="with-border">
                        @foreach ($examen->pruebas as $prueba)
                            <tr class="{{ $prueba->validarResultado($paciente) }} border-box">
                                <td class="border-box text-left">{{ $prueba->Descripcion }}</td>
                                <td class="border-box text-left">{{ $prueba->Resultado }}</td>
                                <td class="border-box text-left">{{ $prueba->Medida }}</td>
                                <td class="border-box text-left">{{ $prueba->valorReferencialFormateado() }}</td>
                            </tr>
                        @endforeach
                        @if ($examen->child)
                            <tr class="border-box text-left">
                                <td class="border-box text-left">
                                    Interpretación/Comentarios:
                                </td>
                                <td colspan="3" class="border-box text-left wrap">
                                    {{ $examen->Comentarios }}
                                </td>
                            </tr>
                        @endif
                        @if ($examen->valido->IdEmpleado != null)
                            <tr>
                                <th colspan="2" class="border-top-bottom text-left">
                                    <div>
                                        {{ 'VALIDADO POR: ' . $examen->valido->FullName }}
                                    </div>
                                </th>
                                <th colspan="2" class="border-top-bottom text-left">
                                    @if ($examen->HoraValidacion != null)
                                        <div>
                                            {{ 'Validado el: ' . $examen->FechaValidacion . ' ' . date('h:i A', strtotime($examen->HoraValidacion)) }}
                                        </div>
                                    @endif
                                </th>
                            </tr>
                        @endif
                        @if ($examen->verifico->IdEmpleado != null)
                            <tr>
                                <th colspan="2" class="border-top-bottom text-left">
                                    <div>
                                        {{ 'VERIFICADO POR: ' . $examen->verifico->FullName }}
                                    </div>
                                </th>
                                <th colspan="2" class="border-top-bottom text-left">
                                    @if ($examen->FechaVerificacion != null)
                                        <div>
                                            {{ 'VERIFICADO EL: ' . $examen->FechaVerificacion }}
                                        </div>
                                    @endif
                                </th>
                            </tr>
                        @endif
                    </tbody>
                @else
                    @php
                        $subExamenes = $examen->subexamenes;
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
                                                <th colspan="2" class="border-top-bottom  text-left">
                                                    <div>Fecha y hora de toma de prueba:
                                                        @if ($subexamen->FechaTomaPrueba && $subexamen->child)
                                                            {{ $subexamen->FechaTomaPrueba }}
                                                        @endif
                                                        @if ($subexamen->HoraTomaPrueba && $subexamen->child)
                                                            {{ date('h:i A', strtotime($subexamen->HoraTomaPrueba)) }}
                                                        @endif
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
                                                <th class="border-box">Resultado</th>
                                                <th class="border-box">Medida</th>
                                                <th width='25%' class="border-box">Valor Ref.</th>
                                            </tr>
                                        @endif
                                    </thead>
                                    <tbody class="border-box">
                                        @foreach ($subexamen->pruebas as $prueba)
                                            <tr class="{{ $prueba->validarResultado($paciente) }} border-box">
                                                <td class="border-box">{{ $prueba->Descripcion }}</td>
                                                <td class="border-box">{{ $prueba->Resultado }}</td>
                                                <td class="border-box">{{ $prueba->Medida }}</td>
                                                <td class="border-box">{{ $prueba->valorReferencialFormateado() }}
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
                                                            {{ 'VERIFICADO EL: ' . $subexamen->FechaVerificacion }}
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
        @endforeach
    @endforeach
</body>

</html>
