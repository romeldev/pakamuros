<center>
    @php
        // dd($odontograma);
    @endphp
   <!-- <svg viewBox="0 0 500 200" class="svg-container">
        <line class="svg-pieza-dentaria-ausente" x1="0" y1="100" x2="500" y2="100"></line>
    </svg>-->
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
