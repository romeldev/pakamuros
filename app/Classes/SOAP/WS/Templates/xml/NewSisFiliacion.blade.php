@php
    $config = "";

    foreach($params as $key => $value)
    {
        if(trim($value)!='') {
            $config .= "<str$key>$value</str$key>\n";
        }
    }
@endphp

{!! '<'.'?xml version="1.0" encoding="utf-8"?'.'>' !!}
<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" 
                xmlns:xsd="http://www.w3.org/2001/XMLSchema"
                xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
    <soap:Body>
    <ConsultarAfiliadoFuaE xmlns="http://sis.gob.pe/">
        <intOpcion>{{$opcion}}</intOpcion>
        <strAutorizacion>{{$autorization}}</strAutorizacion>
        <strDni>{{$dni}}</strDni>
        '.$config.'
    </ConsultarAfiliadoFuaE>
    </soap:Body>
</soap:Envelope>