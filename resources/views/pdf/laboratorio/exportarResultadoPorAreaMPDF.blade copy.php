<!DOCTYPE html>
<html lang="es">

<body>
    <watermarkimage src="{{ public_path('img/hosp-svg.jpg') }}" alpha="0.2" size="140,80" />
    @foreach ($items as $key => $area)
        <table class="mt-10" style="border: none!important;" width="100%">
            <thead>
                <tr>
                    <th width="100%" class="text-center title-2">
                        <div class="title-2">{{ $key }}</div>
                    </th>
                </tr>
            </thead>
        </table>
        @foreach ($area as $examen)
            <table style="page-break-inside:avoid;" width='100%'>
                <thead>
                    <tr>
                        <th colspan="4" class="border-top-bottom text-center">
                            <div class="title">{{ $examen->Descripcion }}</div>
                        </th>
                    </tr>
                    <tr>
                        @if ($examen->HoraTomaPrueba != null && $examen->FechaTomaPrueba != null)
                            <th colspan="2" class="border-top-bottom text-left">
                                <div>Fecha y hora de toma de prueba:
                                    {{ $examen->FechaTomaPrueba . '  ' . date('h:i A', strtotime($examen->HoraTomaPrueba)) }}
                                </div>
                            </th>
                        @endif
                        @if ($examen->TipoMuestra)
                            <th colspan="2" class="border-top-bottom text-left">
                                <div>Tipo de muestra:
                                    {{ $examen->TipoMuestra }}
                                </div>
                            </th>
                        @endif
                    </tr>
                    <tr class="border-box">
                        <th class="border-box" width="25%">Descripción</th>
                        <th class="border-box">Resultado</th>
                        <th class="border-box">Medida</th>
                        <th class="border-box">Valor Ref.</th>
                    </tr>
                </thead>
                <tbody class="border-box">
                    @foreach ($examen->pruebas as $prueba)
                        <tr class="{{ $prueba->validarResultado() }} border-box">
                            <td class="border-box">{{ $prueba->Descripcion }}</td>
                            <td class="border-box">{{ $prueba->Resultado }}</td>
                            <td class="border-box">{{ $prueba->Medida }}</td>
                            <td class="border-box">{{ $prueba->valorReferencialFormateado() }}</td>
                        </tr>
                    @endforeach
                    <tr class="border-box">
                        <td class="border-box">
                            Comentarios:
                        </td>
                        <td colspan="3" class="border-box wrap">
                            {{ $examen->Comentarios }}
                        </td>
                    </tr>
                    @if ($examen->empleadoValido != null)
                        <tr class="border-box">
                            <th colspan="2" class="border-box">
                                <div>
                                    {{ 'VALIDADO POR: ' . $examen->empleadoValido->ApellidoPaterno . ' ' . $examen->empleadoValido->ApellidoMaterno . ' ' . $examen->empleadoValido->Nombres }}
                                </div>
                            </th>
                            <th colspan="2" class="border-box">
                                @if ($examen->HoraValidacion != null)
                                    <div>
                                        {{ 'Fecha y hora de validación: ' . $examen->FechaValidacion . ' ' . date('h:i A', strtotime($examen->HoraValidacion)) }}
                                    </div>
                                @endif
                            </th>
                        </tr>
                    @endif
                </tbody>
            </table>
        @endforeach
    @endforeach
</body>

</html>
