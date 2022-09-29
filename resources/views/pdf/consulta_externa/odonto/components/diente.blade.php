@switch($diente->ComponentName)
    @case('DienteSupIzq')
        @include('pdf.consulta_externa.odonto.components.dientes.DienteSupIzq', [
            'diente' => $diente,
            'customDiente' => $customDiente,
        ])
    @break

    @case('DienteSupDer')
        @include('pdf.consulta_externa.odonto.components.dientes.DienteSupDer', [
            'diente' => $diente,
            'customDiente' => $customDiente,
        ])
    @break

    @case('DienteInfDer')
        @include('pdf.consulta_externa.odonto.components.dientes.DienteInfDer', [
            'diente' => $diente,
            'customDiente' => $customDiente,
        ])
    @break

    @case('DienteInfIzq')
        @include('pdf.consulta_externa.odonto.components.dientes.DienteInfIzq', [
            'diente' => $diente,
            'customDiente' => $customDiente,
        ])
    @break
@endswitch
