{!! '<'.'?xml version="1.0" encoding="utf-8"?'.'>' !!}
<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
                xmlns:xsd="http://www.w3.org/2001/XMLSchema"
                xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
    <soap:Body>
    <ConsultarAfiliadoFuaE xmlns="http://sis.gob.pe/">
        <intOpcion>{{$data['opcion']}}</intOpcion>
        <strAutorizacion>{{$data['autorization']}}</strAutorizacion>
        <strDni>{{$data['dni']}}</strDni>
        @foreach ($data['params'] as $key => $value)
            @if (trim($value)!='')
                <str{{$key}}>{{trim($value)}}</str{{$key}}>
            @endif
        @endforeach
    </ConsultarAfiliadoFuaE>
    </soap:Body>
</soap:Envelope>
