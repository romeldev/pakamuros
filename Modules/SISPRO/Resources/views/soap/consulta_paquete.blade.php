<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:v2="http://sis.gob.pe/esb/negocio/registroFuaBatch/v2/">
   <soapenv:Header>
      <v2:requestHeader>
         <v2:canal>{{$canal}}</v2:canal>
         <v2:usuario>{{$usuario}}</v2:usuario>
         <v2:autorizacion>{{$autorizacion}}</v2:autorizacion>
      </v2:requestHeader>
   </soapenv:Header>
   <soapenv:Body>
      <v2:consultarPaqueteRequest>
         <v2:paqueteNombre>{{$nombrePaquete}}</v2:paqueteNombre>
      </v2:consultarPaqueteRequest>
   </soapenv:Body>
</soapenv:Envelope>