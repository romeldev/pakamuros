HTTP request failed: 500 <s:Envelope xmlns:s="http://schemas.xmlsoap.org/soap/envelope/"><s:Body><s:Fault><faultcode xmlns:a="http://schemas.microsoft.com/net/2005/12/windowscommunicationfoundation/dispatcher">a:InternalServiceFault</faultcode><faultstring xml:lang="es-PE">Index was outside the bounds of the array.</faultstring><detail><ExceptionDetail xmlns="http://schemas.datacontract.org/2004/07/System.ServiceModel" xmlns:i="http://www.w3.org/2001/XMLSchema-instance"><HelpLink i:nil="true"/><InnerException i:nil="true"/><Message>Index was outside the bounds of the array.</Message><StackTrace>   at pe.gob.susalud.jr.transaccion.susalud.util.ConAse270_ToBean.cargarCamposREF(String[] , InConAse270 )&#xD;
   at pe.gob.susalud.jr.transaccion.susalud.util.ConAse270_ToBean.traducirEstructura270(String cadena)&#xD;
   at SIS.Negocio.NAcreditacionWS.getConsultaAsegNom(Request param)&#xD;
   at SIS.Servicio.SitedsService.getConsultaAsegNomImplementation(getConsultaAsegNomRequest1 request)&#xD;
   at SIS.Servicio.SitedsService.getConsultaAsegNom(getConsultaAsegNomRequest1 request)&#xD;
   at SyncInvokegetConsultaAsegNom(Object , Object[] , Object[] )&#xD;
   at System.ServiceModel.Dispatcher.SyncMethodInvoker.Invoke(Object instance, Object[] inputs, Object[]&amp; outputs)&#xD;
   at System.ServiceModel.Dispatcher.DispatchOperationRuntime.InvokeBegin(MessageRpc&amp; rpc)&#xD;
   at System.ServiceModel.Dispatcher.ImmutableDispatchRuntime.ProcessMessage5(MessageRpc&amp; rpc)&#xD;
   at System.ServiceModel.Dispatcher.ImmutableDispatchRuntime.ProcessMessage11(MessageRpc&amp; rpc)&#xD;
   at System.ServiceModel.Dispatcher.MessageRpc.Process(Boolean isOperationContextSet)</StackTrace><Type>System.IndexOutOfRangeException</Type></ExceptionDetail></detail></s:Fault></s:Body></s:Envelope>