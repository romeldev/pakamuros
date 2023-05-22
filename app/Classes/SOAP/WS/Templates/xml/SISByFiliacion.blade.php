{!! '<'.'?xml version="1.0" encoding="utf-8"?'.'>' !!}
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope"
               xmlns:sis="http://www.sis.gob.pe/">
   <soap:Header/>
   <soap:Body>
      <sis:BuscarAsegurados>
         <!--Optional:-->
         <sis:Disa>{{$data->Disa}}</sis:Disa>
         <!--Optional:-->
         <sis:TipoFormato>{{$data->TipoFormato}}</sis:TipoFormato>
         <!--Optional:-->
         <sis:Contrato>{{$data->Contrato}}</sis:Contrato>
         <!--Optional:-->
         <sis:Correlativo>{{$dta->Correlativo ?? ''}}</sis:Correlativo>
         <!--Optional:-->
         <sis:CodTabla>{{$data->CodTabla ?? ''}}</sis:CodTabla>
      </sis:BuscarAsegurados>
   </soap:Body>
</soap:Envelope>
