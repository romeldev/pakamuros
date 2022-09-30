<div class="odonto-col-end">
    <div class="align-self-end">
        <strong class="info-text-xs {{ needle($customDiente)->getClassText }}">{{ needle($customDiente)->getCondText }}
        </strong>
    </div>
    <div class="align-self-end">
        <strong class="info-text-xs">{{ $diente->Name }}</strong>
    </div>
    @include("pdf.consulta_externa.odonto.components.dientes.$diente->ComponentName", [
        'diente' => $diente,
        'customDiente' => $customDiente,
    ])
</div>
