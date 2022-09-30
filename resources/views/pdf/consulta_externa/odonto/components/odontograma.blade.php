<center>
    @php
        // dd($odontograma);
    @endphp
    <div class="odonto-row text-center">
        @foreach ($odontograma['sup'] as $diente)
            <div class="diente-with">
                    @include('pdf.consulta_externa.odonto.components.diente', [
                        'diente' => $diente,
                        'customDiente' => needle($dientes)->{$diente->id},
                    ])
            </div>
        @endforeach
    </div>
    <div class="odonto-row text-center">
        @foreach ($odontograma['sup_infante'] as $diente)
            <div class="diente-with">
                @include('pdf.consulta_externa.odonto.components.diente', [
                    'diente' => $diente,
                    'customDiente' => needle($dientes)->{$diente->id},
                ])
            </div>
        @endforeach
    </div>
    <div class="odonto-row text-center">
        @foreach ($odontograma['inf_infante'] as $diente)
            <div class="diente-with">
                @include('pdf.consulta_externa.odonto.components.diente', [
                    'diente' => $diente,
                    'customDiente' => needle($dientes)->{$diente->id},
                ])
            </div>
        @endforeach
    </div>
    <div class="odonto-row text-center">
        @foreach ($odontograma['inf'] as $diente)
            <div class="diente-with">
                @include('pdf.consulta_externa.odonto.components.diente', [
                    'diente' => $diente,
                    'customDiente' => needle($dientes)->{$diente->id},
                ])
            </div>
        @endforeach
    </div>
</center>
