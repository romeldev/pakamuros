<?xml version="1.0" encoding="utf-8"?>
<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema"
    xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
    <soap:Body>
        <GetReniec xmlns="http://tempuri.org/">
            <strDNIAuto>47525803</strDNIAuto>
            <strDNICon>{{$data['dni']}}</strDNICon>
        </GetReniec>
    </soap:Body>
</soap:Envelope>
