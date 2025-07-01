<s:Envelope xmlns:s="http://schemas.xmlsoap.org/soap/envelope/">
    <s:Body xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema">
        <getConsultaAsegCodRequest xmlns="http://www.susalud.gob.pe/ws/siteds/schemas">
            <coExcepcion>0000</coExcepcion>
            <txNombre>{{ $txNombre }}</txNombre>
            <coIafa>{{ $coIafa }}</coIafa>
            <txPeticion>{{ $txPeticion }}</txPeticion>
        </getConsultaAsegCodRequest>
    </s:Body>
</s:Envelope>