<center>
    @php
        $dientesOriginales = $odontograma->OriginalDientes;
        $dientes = collect($dientes);
        $tiposRaiz = $dientesOriginales['sup']->map(function ($diente) {
            return $diente->Raiz->clave;
        })->unique();
        // dd($tiposRaiz);
    @endphp
   <!-- <svg viewBox="0 0 500 200" class="svg-container">
        <line class="svg-pieza-dentaria-ausente" x1="0" y1="100" x2="500" y2="100"></line>
    </svg>-->
    <div class="odonto-row text-center">
        @foreach ($dientesOriginales['sup'] as $diente)
            <div class="diente-with">
                @include('odonto::components.diente', [
                    'diente' => $diente,
                    'customDiente' => $dientes->where('id', $diente->id)->first(),
                ])
            </div>
        @endforeach
    </div>
    <div class="odonto-row  odonto-row-center text-center">
        @foreach ($dientesOriginales['sup_infante'] as $diente)
            <div class="diente-with">
                @include('odonto::components.diente', [
                    'diente' => $diente,
                    'customDiente' => $dientes->where('id', $diente->id)->first(),
                ])
            </div>
        @endforeach
    </div>
    <div class="odonto-row  odonto-row-center text-center">
        @foreach ($dientesOriginales['inf_infante'] as $diente)
            <div class="diente-with">
                @include('odonto::components.diente', [
                    'diente' => $diente,
                    'customDiente' => $dientes->where('id', $diente->id)->first(),
                ])
            </div>
        @endforeach
    </div>
    <div class="odonto-row text-center">
        @foreach ($dientesOriginales['inf'] as $diente)
            <div class="diente-with">
                @include('odonto::components.diente', [
                    'diente' => $diente,
                    'customDiente' => $dientes->where('id', $diente->id)->first(),
                ])
            </div>
        @endforeach
    </div>
</center>
