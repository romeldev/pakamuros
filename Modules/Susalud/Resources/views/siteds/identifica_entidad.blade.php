<s:Envelope xmlns:s="http://schemas.xmlsoap.org/soap/envelope/">
    <s:Body xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema">
        <getConsultaEntVinculadaRequest xmlns="http://www.susalud.gob.pe/ws/siteds/schemas">
            <txNombre>278_CON_ENT_VINC</txNombre>
            <coExcepcion>0000</coExcepcion>
            <coIafa>{{ $coIafa }}</coIafa>
            <txPeticion>{{ $txtPeticion }}</txPeticion>
        </getConsultaEntVinculadaRequest>
    </s:Body>
</s:Envelope>