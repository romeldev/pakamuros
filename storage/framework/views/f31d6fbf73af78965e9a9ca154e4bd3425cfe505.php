<?php echo '<'.'?xml version="1.0" encoding="utf-8"?'.'>'; ?>

<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope"
               xmlns:sis="http://www.sis.gob.pe/">
   <soap:Header/>
   <soap:Body>
      <sis:BuscarAsegurados>
         <!--Optional:-->
         <sis:Disa><?php echo e($data->Disa); ?></sis:Disa>
         <!--Optional:-->
         <sis:TipoFormato><?php echo e($data->TipoFormato); ?></sis:TipoFormato>
         <!--Optional:-->
         <sis:Contrato><?php echo e($data->Contrato); ?></sis:Contrato>
         <!--Optional:-->
         <sis:Correlativo><?php echo e($dta->Correlativo ?? ''); ?></sis:Correlativo>
         <!--Optional:-->
         <sis:CodTabla><?php echo e($data->CodTabla ?? ''); ?></sis:CodTabla>
      </sis:BuscarAsegurados>
   </soap:Body>
</soap:Envelope>
<?php /**PATH C:\laragon\www\pakamuros\app\Classes\SOAP\WS\Templates/xml/SISByFiliacion.blade.php ENDPATH**/ ?>