<s:Envelope xmlns:s="http://schemas.xmlsoap.org/soap/envelope/">
    <s:Header>
        <Security xmlns="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd">
            <wsse:UsernameToken wsu:Id="SecurityToken-79ebe484-a1cb-4e61-9f62-cd66df8bfebc"
                xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd"
                xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd">
                <wsse:Username>{{ $username }}</wsse:Username>
                <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordText">{{ $password }}</wsse:Password>
                <wsu:Created>{{ $created }}</wsu:Created>
            </wsse:UsernameToken>
        </Security>
    </s:Header>
    <s:Body>
        <busquedaDatosAsegurado xmlns="http://www.susalud.gob.pe/ServiceAcreditacion/"
            xmlns:i="http://www.w3.org/2001/XMLSchema-instance">
            <txNombre xmlns="">{{ $txNombre }}</txNombre>
            <coRemitente xmlns="">{{ $coRemitente }}</coRemitente>
            <txPeticion xmlns="">{{ $txPeticion }}</txPeticion>
        </busquedaDatosAsegurado>
    </s:Body>
</s:Envelope>
