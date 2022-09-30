@php
$isSup = str_contains($diente->cuadrante_text, 'sup');
@endphp

@if ($isSup)
    <div class="odonto-table">
        <div class="odonto-table-col">
            <div class="odonto-table-row">
                <strong
                    class="info-text-xs {{ needle($customDiente)->getClassText }}">{{ needle($customDiente)->getCondText }}
                </strong>
            </div>
            <div class="odonto-table-row">
                <strong class="info-text-xs">{{ $diente->Name }}</strong>
            </div>
            <div class="odonto-table-row">
                @include("pdf.consulta_externa.odonto.components.dientes.$diente->ComponentName", [
                    'diente' => $diente,
                    'customDiente' => $customDiente,
                ])
            </div>
        </div>
    </div>
@else
    <div class="odonto-table">
        <div class="odonto-table-col">
            <div class="odonto-table-row">
                @include("pdf.consulta_externa.odonto.components.dientes.$diente->ComponentName", [
                    'diente' => $diente,
                    'customDiente' => $customDiente,
                ])
            </div>
            <div class="odonto-table-row">
                <strong class="info-text-xs">{{ $diente->Name }}</strong>
            </div>
            <div class="odonto-table-row">
                <strong
                    class="info-text-xs {{ needle($customDiente)->getClassText }}">{{ needle($customDiente)->getCondText }}
                </strong>
            </div>
        </div>
    </div>
@endif
