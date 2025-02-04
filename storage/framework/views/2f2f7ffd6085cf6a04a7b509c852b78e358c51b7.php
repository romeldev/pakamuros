<?xml version="1.0" encoding="utf-8"?>
<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
  <soap:Header>
    <Credencialmq xmlns="http://tempuri.org/">
      <app><?php echo e($credenciales->app); ?></app>
      <usuario><?php echo e($credenciales->usuario); ?></usuario>
      <clave><?php echo e($credenciales->clave); ?></clave>
    </Credencialmq>
  </soap:Header>
  <soap:Body>
    <obtenerDatosBasicos xmlns="http://tempuri.org/">
      <nrodoc><?php echo e($dni); ?></nrodoc>
    </obtenerDatosBasicos>
  </soap:Body>
</soap:Envelope>
<?php /**PATH C:\laragon\www\pakamuros\resources\views/templates/wsReniecMQ/basico.blade.php ENDPATH**/ ?>