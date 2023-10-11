<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:v2="http://sis.gob.pe/esb/negocio/registroFuaBatch/v2/">
   <soapenv:Header>
      <v2:requestHeader>
         <v2:canal>OpenClinic</v2:canal>
         <v2:usuario>HGJAEN</v2:usuario>
         <v2:autorizacion>123456</v2:autorizacion>
      </v2:requestHeader>
   </soapenv:Header>
   <soapenv:Body>
      <v2:registrarFuaRequest>
         <v2:nombreZip>0000421020230700001.zip</v2:nombreZip>
         <v2:dataZip>cid:0000421020230700001.zip</v2:dataZip>
      </v2:registrarFuaRequest>
   </soapenv:Body>
</soapenv:Envelope>
