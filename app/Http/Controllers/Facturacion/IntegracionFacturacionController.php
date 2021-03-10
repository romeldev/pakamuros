<?php

namespace App\Http\Controllers\Facturacion;

use App\Http\Controllers\Controller;
use App\Jobs\NuevoComprobante;
use App\Models\Caja\CajaGestion;
use App\Models\Facturacion\Caja;
use App\Models\Facturacion\CajaComprobantePago;
use App\Models\Facturacion\Empleado;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use App\Models\Facturacion\Paciente;
use App\Models\Facturacion\Proveedor;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;

class IntegracionFacturacionController extends Controller
{
    public function sendAllToApiPending()
    {
        $comprobantesPendientes = HGJFacturacionElectronicaControl::pendiente()->get();
        foreach ($comprobantesPendientes as $pendiente) {
            $respuestaJSON = $this->newInvoice($pendiente->idComprobantePago);
            $pendiente->respuesta   = $respuestaJSON;
            $pendiente->enviado     = 1;
            $pendiente->save();
            echo "Comprobante ID: {$pendiente->idComprobantePago} enviado a API satisfactoriamente. <br>";
        }
    }

    public function newInvoice($idCajaComprobantePago)
    {
        //        $idCajaComprobantePago              = 1109;
        $objComprobante                     = CajaComprobantePago::find($idCajaComprobantePago);

        if (empty($objComprobante)) {
            throw new \Exception("No se ha encontrado el comprobante con el ID $idCajaComprobantePago");
        }

        // DATOS GENERALES
        $comprobanteAPI                                         = array();
        $comprobanteAPI["serie_documento"]                      = $objComprobante->NroSerie;
        $comprobanteAPI["numero_documento"]                     = intval($objComprobante->NroDocumento);
        $comprobanteAPI["fecha_de_emision"]                     = $objComprobante->fechaEmision->format('Y-m-d');
        $comprobanteAPI["hora_de_emision"]                      = $objComprobante->fechaEmision->format('H:i:s');
        $comprobanteAPI["codigo_tipo_operacion"]                = "0101";
        $comprobanteAPI["codigo_tipo_documento"]                = ($objComprobante->IdTipoComprobante == 2) ? "01" : "03";
        $comprobanteAPI["codigo_tipo_moneda"]                   = "PEN";
        $comprobanteAPI["fecha_de_vencimiento"]                 = $objComprobante->fechaEmision->format('Y-m-d');
        $comprobanteAPI["numero_orden_de_compra"]               = $objComprobante->IdComprobantePago;

        // DATOS DEL PACIENTE
        $cliente                                                = array();

        if (!empty($objComprobante->RUC)) {
            // Comprobante emitido con factura
            $objProveedor                                       = Proveedor::where('Ruc', $objComprobante->RUC)->firstOrFail();
            $cliente["codigo_tipo_documento_identidad"]         = "6";
            $cliente["numero_documento"]                        = $objProveedor->Ruc;
            $cliente["apellidos_y_nombres_o_razon_social"]      = $objProveedor->RazonSocial;
            $cliente["codigo_pais"]                             = "PE";
            $cliente["ugibeo"]                                  = "60801";
            $cliente["direccion"]                               = $objProveedor->direccion;
            $cliente["correo_electronico"]                      = $objProveedor->email;
            $cliente["telefono"]                                = null;
        } else if (!empty($objComprobante->IdPaciente)) {
            $objPaciente                                        = Paciente::find($objComprobante->IdPaciente);
            switch ($objPaciente->IdDocIdentidad) {
                case 1: {
                        $cliente["codigo_tipo_documento_identidad"]         = "1";
                        $cliente["numero_documento"]                        = $objPaciente->NroDocumento;
                    }
                    break;
                case 2: {
                        $cliente["codigo_tipo_documento_identidad"] = "4";
                        $cliente["numero_documento"]                = $objPaciente->NroDocumento;
                    }
                    break;
                case 3: {
                        $cliente["codigo_tipo_documento_identidad"] = "7";
                        $cliente["numero_documento"]                = $objPaciente->NroDocumento;
                    }
                    break;
                default: {
                        $cliente["codigo_tipo_documento_identidad"]         = "0";
                        $cliente["numero_documento"]                        = "99999999";
                        $cliente["apellidos_y_nombres_o_razon_social"]      = $objComprobante->RazonSocial;
                        $cliente["codigo_pais"]                             = "PE";
                        $cliente["ugibeo"]                                  = "60801";
                        $cliente["direccion"]                               = "-";
                        $cliente["correo_electronico"]                      = null;
                        $cliente["telefono"]                                = null;
                    }
            }

            if (in_array($objPaciente->IdDocIdentidad, ["1", "4", "7"])) {
                $cliente["apellidos_y_nombres_o_razon_social"]      = $objPaciente->nombre_completo;
                $cliente["codigo_pais"]                             = "PE";
                $cliente["ugibeo"]                                  = "60801";
                $cliente["direccion"]                               = $objPaciente->DireccionDomicilio;
                $cliente["correo_electronico"]                      = null;
                $cliente["telefono"]                                = $objPaciente->Telefono;
            }
        } else {
            $cliente["codigo_tipo_documento_identidad"]         = "0";
            $cliente["numero_documento"]                        = "99999999";
            $cliente["apellidos_y_nombres_o_razon_social"]      = $objComprobante->RazonSocial;
            $cliente["codigo_pais"]                             = "PE";
            $cliente["ugibeo"]                                  = "60801";
            $cliente["direccion"]                               = "-";
            $cliente["correo_electronico"]                      = null;
            $cliente["telefono"]                                = null;
        }

        $comprobanteAPI["datos_del_cliente_o_receptor"] = $cliente;

        //DATOS DE DESCUENTO (OPCIONAL - Solo enviar cuando existe descuento)
        if ($objComprobante->Exoneraciones > 0.00) {
            $descuentoRest                                  = array();
            $descuentoRest["codigo"]                        = "02";
            $descuentoRest["descripcion"]                   = "DESCUENTO GLOBAL QUE AFECTA LA BASE IMPONIBLE";
            $descuentoRest["factor"]                        = round($objComprobante->Exoneraciones / $objComprobante->SubTotal, 2);
            $descuentoRest["monto"]                         = round($objComprobante->Exoneraciones, 2);

            // SISGALENPLUS tiene una particularidad: Guarda los datos de manera diferente para boleta que para factura
            // Para boleta el subtotal incluye la exoneracion o descuento.
            // Para factura el subtotal no incluye la exoneracion o descuento.
            // 2 = Factura en SISGALENPLUS
            if ($objComprobante->IdTipoComprobante == 2) {
                $descuentoRest["base"]                          = $objComprobante->SubTotal + $objComprobante->Exoneraciones;
            } else {
                $descuentoRest["base"]                          = $objComprobante->SubTotal;
            }

            $comprobanteAPI["descuentos"][]                 = $descuentoRest;
        }


        // MONTOS TOTALES
        $totalesRest                                        = array();
        // ######################################################################################
        // Solo enviar si existe un descuento registrado
        if ($objComprobante->Exoneraciones > 0.00) {
            $totalesRest["total_descuentos"]                = $objComprobante->Exoneraciones;
        }
        // ######################################################################################

        $totalesRest["total_exportacion"]                  = 0.00;
        $totalesRest["total_operaciones_gravadas"]         = 0.00;

        // SISGALENPLUS tiene una particularidad: Guarda los datos de manera diferente para boleta que para factura
        // Para boleta el subtotal incluye la exoneracion o descuento.
        // Para factura el subtotal no incluye la exoneracion o descuento.
        // 2 = Factura en SISGALENPLUS
        if ($objComprobante->IdTipoComprobante == 2) {
            $totalesRest["total_operaciones_inafectas"]     = $objComprobante->SubTotal + $objComprobante->Exoneraciones;
        } else {
            $totalesRest["total_operaciones_inafectas"]     = $objComprobante->SubTotal;
        }

        $totalesRest["total_operaciones_exoneradas"]       = 0.00;
        $totalesRest["total_operaciones_gratuitas"]        = 0.00;
        $totalesRest["total_igv"]                          = 0.00;
        $totalesRest["total_impuestos"]                    = 0.00;
        $totalesRest["total_valor"]                        = $objComprobante->Total;
        $totalesRest["total_venta"]                        = $objComprobante->Total;
        $comprobanteAPI["totales"]                         = $totalesRest;


        // ITEMS DE CADA PRODUCTO
        $objDetalles    =   CajaComprobantePago::detalleComprobante($objComprobante->NroSerie,  $objComprobante->NroDocumento);
        $itemsRest    = array();

        foreach ($objDetalles as $objDetalle) {
            $item_codigo_interno                = $objDetalle->Codigo;
            $item_descripcion                   = $objDetalle->Nombre;
            $item_codigo_producto_sunat         = null;
            $item_unidad_de_medida              = $objDetalle->EsCPT == 1 ? "ZZ" : "NIU";
            $item_cantidad                      = $objDetalle->Cantidad;
            $item_valor_unitario                = $objDetalle->PrecioUnitario;
            $item_codigo_tipo_precio            = "01";
            $item_precio_unitario               = $objDetalle->PrecioUnitario;
            $item_codigo_tipo_afectacion_igv    = "30";
            $item_total_base_igv                = $objDetalle->Cantidad * $objDetalle->PrecioUnitario;
            $item_porcentaje_igv                = 18.00;
            $item_total_igv                     = 0.00;
            $item_total_impuestos               = 0.00;
            $item_total_valor_item              = $objDetalle->Cantidad * $objDetalle->PrecioUnitario;
            $item_total_item                    = $objDetalle->Cantidad * $objDetalle->PrecioUnitario;
            $itemsRest[]                      =
                [
                    'codigo_interno'                    =>  $item_codigo_interno,
                    'descripcion'                       =>  $item_descripcion,
                    'codigo_producto_sunat'             =>  $item_codigo_producto_sunat,
                    'unidad_de_medida'                  =>  $item_unidad_de_medida,
                    'cantidad'                          =>  $item_cantidad,
                    'valor_unitario'                    =>  $item_valor_unitario,
                    'codigo_tipo_precio'                =>  $item_codigo_tipo_precio,
                    'precio_unitario'                   =>  $item_precio_unitario,
                    'codigo_tipo_afectacion_igv'        =>  $item_codigo_tipo_afectacion_igv,
                    'total_base_igv'                    =>  $item_total_base_igv,
                    'porcentaje_igv'                    =>  $item_porcentaje_igv,
                    'total_igv'                         =>  $item_total_igv,
                    'total_impuestos'                   =>  $item_total_impuestos,
                    'total_valor_item'                  =>  $item_total_valor_item,
                    'total_item'                        =>  $item_total_item
                ];
        }
        $comprobanteAPI["items"]    = $itemsRest;

        // :: PAGOS ::
        $pagosRest                                      = array();
        $pagosRest["codigo_metodo_pago"]                = "01";
        $pagosRest["codigo_destino_pago"]               = null;
        $pagosRest["referencia"]                        = "EFECT";
        $pagosRest["monto"]                             = $objComprobante->Total;
        $comprobanteAPI["pagos"][]                      = $pagosRest;

        // :: DATOS ADICIONALES
        $objDetalle                                 = $objDetalles[0];
        $adicional_idCajero                         = "ID Cajero: {$objDetalle->IdCajero}";
        $adicional_idCajaGestion                    = "ID Gestión Caja: {$objDetalle->IdGestionCaja}";
        $adicional_nombreCaja                       = "Nombre caja: {$objDetalle->nombreCaja}";
        $adicional_usuarioDespacho                  = "Usuario caja: {$objDetalle->UsuarioDespacho}";
        $comprobanteAPI["informacion_adicional"]    = "$adicional_idCajero|$adicional_idCajaGestion|$adicional_nombreCaja|$adicional_usuarioDespacho";

        // Codificar JSON
        $comprobanteAPIJSON         = json_encode($comprobanteAPI);
        //        exit($comprobanteAPIJSON);
        $respuestaAPI               = $this->curlRequestAPI($comprobanteAPIJSON, 'documents', $objDetalle->IdCajero);
        return $respuestaAPI;
    }


    // *****************************************************************************************************************
    // *****************************************************************************************************************
    // ************************* NOTA DE CREDITO PARA BOLETAS Y FACTURAS DE SERVICIOS **********************************
    // *****************************************************************************************************************
    // *****************************************************************************************************************

    public function newCreditNote($idCajaComprobantePago, $idTipoNota, $motivo, $idCajero, $idGestionCaja)
    {
        // Obtener el comprobante de pago
        $objComprobante                     = CajaComprobantePago::find($idCajaComprobantePago);

        if (empty($objComprobante)) {
            throw new \Exception("No se ha encontrado el comprobante con el ID $idCajaComprobantePago");
        }

        // OBTENER DATOS DE CAJA
        $cajero = Empleado::find($idCajero);
        $gestionCaja = CajaGestion::find($idGestionCaja);
        $caja = Caja::find($gestionCaja->IdCaja);

        // Crear serie de nota de crédito acorde a la serie del documento oficial
        $letraComprobante = substr($objComprobante->NroSerie, 0, 1);
        $nroComprobante   = substr($objComprobante->NroSerie, -2);

        // Crear serie nota de credito
        $serieNota = $letraComprobante.'C'.$nroComprobante;


        // DATOS GENERALES ---------------------------------------------------------------------------------------------
        $comprobanteAPI                                         = array();
        $comprobanteAPI["serie_documento"]                      = $serieNota;
        $comprobanteAPI["numero_documento"]                     = "#";
        $comprobanteAPI["fecha_de_emision"]                     = date('Y-m-d');
        $comprobanteAPI["hora_de_emision"]                      = date('H:i:s');
        $comprobanteAPI["codigo_tipo_documento"]                = "07";
        $comprobanteAPI["codigo_tipo_nota"]                     = $idTipoNota;
        $comprobanteAPI["motivo_o_sustento_de_nota"]            = $motivo;
        $comprobanteAPI["codigo_tipo_moneda"]                   = "PEN";
        $comprobanteAPI["numero_orden_de_compra"]               = $objComprobante->IdComprobantePago;

        // DOCUMENTO AFECTADO
        $documentoAfectado                                      = array();
        $documentoAfectado["serie_documento"]                   = $objComprobante->NroSerie;
        $documentoAfectado["numero_documento"]                  = intval($objComprobante->NroDocumento);
        $documentoAfectado["codigo_tipo_documento"]             = ($objComprobante->IdTipoComprobante == 2) ? "01" : "03";
        $comprobanteAPI["documento_afectado"]                   = $documentoAfectado;


        // DATOS DEL PACIENTE ------------------------------------------------------------------------------------------
        $cliente                                                = array();

        if (!empty($objComprobante->RUC)) {
            // Comprobante emitido con factura
            $objProveedor                                       = Proveedor::where('Ruc', $objComprobante->RUC)->firstOrFail();
            $cliente["codigo_tipo_documento_identidad"]         = "6";
            $cliente["numero_documento"]                        = $objProveedor->Ruc;
            $cliente["apellidos_y_nombres_o_razon_social"]      = $objProveedor->RazonSocial;
            $cliente["codigo_pais"]                             = "PE";
            $cliente["ugibeo"]                                  = "60801";
            $cliente["direccion"]                               = $objProveedor->direccion;
            $cliente["correo_electronico"]                      = $objProveedor->email;
            $cliente["telefono"]                                = null;
        } else if (!empty($objComprobante->IdPaciente)) {
            $objPaciente                                        = Paciente::find($objComprobante->IdPaciente);
            switch ($objPaciente->IdDocIdentidad) {
                case 1: {
                    $cliente["codigo_tipo_documento_identidad"]         = "1";
                    $cliente["numero_documento"]                        = $objPaciente->NroDocumento;
                }
                    break;
                case 2: {
                    $cliente["codigo_tipo_documento_identidad"] = "4";
                    $cliente["numero_documento"]                = $objPaciente->NroDocumento;
                }
                    break;
                case 3: {
                    $cliente["codigo_tipo_documento_identidad"] = "7";
                    $cliente["numero_documento"]                = $objPaciente->NroDocumento;
                }
                    break;
                default: {
                    $cliente["codigo_tipo_documento_identidad"]         = "0";
                    $cliente["numero_documento"]                        = "99999999";
                    $cliente["apellidos_y_nombres_o_razon_social"]      = $objComprobante->RazonSocial;
                    $cliente["codigo_pais"]                             = "PE";
                    $cliente["ugibeo"]                                  = "60801";
                    $cliente["direccion"]                               = "-";
                    $cliente["correo_electronico"]                      = null;
                    $cliente["telefono"]                                = null;
                }
            }

            if (in_array($objPaciente->IdDocIdentidad, ["1", "4", "7"])) {
                $cliente["apellidos_y_nombres_o_razon_social"]      = $objPaciente->nombre_completo;
                $cliente["codigo_pais"]                             = "PE";
                $cliente["ugibeo"]                                  = "60801";
                $cliente["direccion"]                               = $objPaciente->DireccionDomicilio;
                $cliente["correo_electronico"]                      = null;
                $cliente["telefono"]                                = $objPaciente->Telefono;
            }
        } else {
            $cliente["codigo_tipo_documento_identidad"]         = "0";
            $cliente["numero_documento"]                        = "99999999";
            $cliente["apellidos_y_nombres_o_razon_social"]      = $objComprobante->RazonSocial;
            $cliente["codigo_pais"]                             = "PE";
            $cliente["ugibeo"]                                  = "60801";
            $cliente["direccion"]                               = "-";
            $cliente["correo_electronico"]                      = null;
            $cliente["telefono"]                                = null;
        }

        $comprobanteAPI["datos_del_cliente_o_receptor"] = $cliente;

        // TOTALES ----------------------------------------------------------------------------------------
        $totalesRest                                        = array();
        // ######################################################################################
        // Solo enviar si existe un descuento registrado
//        if ($objComprobante->Exoneraciones > 0.00) {
//            $totalesRest["total_descuentos"]                = $objComprobante->Exoneraciones;
//        }
        // ######################################################################################

        $totalesRest["total_exportacion"]                  = 0.00;
        $totalesRest["total_operaciones_gravadas"]         = 0.00;

        // SISGALENPLUS tiene una particularidad: Guarda los datos de manera diferente para boleta que para factura
        // Para boleta el subtotal incluye la exoneracion o descuento.
        // Para factura el subtotal no incluye la exoneracion o descuento.
        // 2 = Factura en SISGALENPLUS
        if ($objComprobante->IdTipoComprobante == 2) {
            $totalesRest["total_operaciones_inafectas"]     = $objComprobante->SubTotal + $objComprobante->Exoneraciones;
        } else {
            $totalesRest["total_operaciones_inafectas"]     = $objComprobante->SubTotal;
        }

        $totalesRest["total_operaciones_exoneradas"]       = 0.00;
        $totalesRest["total_operaciones_gratuitas"]        = 0.00;
        $totalesRest["total_igv"]                          = 0.00;
        $totalesRest["total_impuestos"]                    = 0.00;
        $totalesRest["total_valor"]                        = $objComprobante->Total;
        $totalesRest["total_venta"]                        = $objComprobante->Total;
        $comprobanteAPI["totales"]                         = $totalesRest;


        // ITEMS DE CADA PRODUCTO --------------------------------------------------------------------------------------
        $objDetalles    =   CajaComprobantePago::detalleComprobante($objComprobante->NroSerie,  $objComprobante->NroDocumento);
        $itemsRest    = array();

        foreach ($objDetalles as $objDetalle) {
            $item_codigo_interno                = $objDetalle->Codigo;
            $item_descripcion                   = $objDetalle->Nombre;
            $item_codigo_producto_sunat         = null;
            $item_unidad_de_medida              = $objDetalle->EsCPT == 1 ? "ZZ" : "NIU";
            $item_cantidad                      = $objDetalle->Cantidad;
            $item_valor_unitario                = $objDetalle->PrecioUnitario;
            $item_codigo_tipo_precio            = "01";
            $item_precio_unitario               = $objDetalle->PrecioUnitario;
            $item_codigo_tipo_afectacion_igv    = "30";
            $item_total_base_igv                = $objDetalle->Cantidad * $objDetalle->PrecioUnitario;
            $item_porcentaje_igv                = 18.00;
            $item_total_igv                     = 0.00;
            $item_total_impuestos               = 0.00;
            $item_total_valor_item              = $objDetalle->Cantidad * $objDetalle->PrecioUnitario;
            $item_total_item                    = $objDetalle->Cantidad * $objDetalle->PrecioUnitario;
            $itemsRest[]                      =
                [
                    'codigo_interno'                    =>  $item_codigo_interno,
                    'descripcion'                       =>  $item_descripcion,
                    'codigo_producto_sunat'             =>  $item_codigo_producto_sunat,
                    'unidad_de_medida'                  =>  $item_unidad_de_medida,
                    'cantidad'                          =>  $item_cantidad,
                    'valor_unitario'                    =>  $item_valor_unitario,
                    'codigo_tipo_precio'                =>  $item_codigo_tipo_precio,
                    'precio_unitario'                   =>  $item_precio_unitario,
                    'codigo_tipo_afectacion_igv'        =>  $item_codigo_tipo_afectacion_igv,
                    'total_base_igv'                    =>  $item_total_base_igv,
                    'porcentaje_igv'                    =>  $item_porcentaje_igv,
                    'total_igv'                         =>  $item_total_igv,
                    'total_impuestos'                   =>  $item_total_impuestos,
                    'total_valor_item'                  =>  $item_total_valor_item,
                    'total_item'                        =>  $item_total_item
                ];
        }
        $comprobanteAPI["items"]    = $itemsRest;

        // DATOS ADICIONALES -------------------------------------------------------------------------------------------
        $objDetalle                                 = $objDetalles[0];
        $adicional_idCajero                         = "ID Cajero: {$idCajero}";
        $adicional_idCajaGestion                    = "ID Gestión Caja: {$idGestionCaja}";
        $adicional_nombreCaja                       = "Nombre caja: {$caja->Descripcion}";
        $adicional_usuarioDespacho                  = "Usuario caja: {$cajero->nombre_completo}";
        $comprobanteAPI["informacion_adicional"]    = "$adicional_idCajero|$adicional_idCajaGestion|$adicional_nombreCaja|$adicional_usuarioDespacho";

        // ACCIONES ----------------------------------------------------------------------------------------------------
        $acciones = array();
        $acciones["formato_pdf"] = "ticket";
        $comprobanteAPI["acciones"]    = $acciones;

        // Codificar JSON ----------------------------------------------------------------------------------------------
        $comprobanteAPIJSON         = json_encode($comprobanteAPI);
        $respuestaAPI               = $this->curlRequestAPI($comprobanteAPIJSON, 'documents', $objDetalle->IdCajero);
        return $respuestaAPI;

    }

    public function procesarAnulacionComprobantes()
    {
        $objComprobantesAnular = HGJFacturacionElectronicaControl::where([['enviado', 0], ['tipo_operacion', 2]])->get();
        if ($objComprobantesAnular->count() === 0) {
            throw new Exception("No se encontraron comprobantes pedientes de anulacion");
        } else {
            $comprobantesAnulados = 0;
            $comprobantesSinAnular = 0;
            foreach ($objComprobantesAnular as $key => $objComprobante) {
                $respuesta = $this->voidInvoice($objComprobante->idComprobantePago);
                if ($respuesta) {
                    $comprobantesAnulados++;
                } else {
                    $comprobantesSinAnular++;
                }
            }
        }
        return "$comprobantesAnulados comprobantes fueron procesados y $comprobantesSinAnular no fueron anulados ";
    }

    public function voidInvoice($idCajaComprobantePago)
    {
        //Busca peticion de anulacion que aun no se ha enviado
        if (!$objComprobanteAnular = HGJFacturacionElectronicaControl::where([['idComprobantePago', $idCajaComprobantePago], ['enviado', 0], ['tipo_operacion', 2]])->first()) {
            //throw new \Exception("El comprobante con el ID $idCajaComprobantePago no tiene peticion de anulación");
            return false;
        } else {
            //Busca comprobantes que han sido enviados
            if (!$objComprobante = HGJFacturacionElectronicaControl::where([['idComprobantePago', $idCajaComprobantePago], ['enviado', 1], ['tipo_operacion', 1]])->first()) {
                //throw new \Exception("No se ha encontrado el comprobante con el ID $idCajaComprobantePago");
                return false;
            } else {
                //Datos a enviar
                $comprobanteApi = array();
                $comprobanteAPI["fecha_de_emision_de_documentos"] = date('Y-m-d', strtotime($objComprobante->fecha));
                if ($objComprobanteAnular->id_tipo_comprobante == 3) {
                    $comprobanteAPI["codigo_tipo_proceso"]            = "3";
                }
                $respuesta                                        = json_decode($objComprobante->respuesta);
                if (empty($respuesta)) {
                    //throw new \Exception("No se ha encontrado el comprobante con el ID $idCajaComprobantePago en la facturacion electronica");
                    return false;
                } else {
                    if (!$respuesta->success) {
                        //throw new \Exception("El comprobante con el ID $idCajaComprobantePago no se envio correctamente");
                        return false;
                    } else {
                        $data                                             = $respuesta->data;
                        $documento                                        = array();
                        $documento["external_id"]                         = $data->external_id;
                        $documento["motivo_anulacion"]                         = "NO ESPECIFICO";
                        $documentos                                       = [$documento];
                        $comprobanteAPI["documentos"]                     = $documentos;

                        // Codificar JSON
                        $comprobanteAPIJSON         = json_encode($comprobanteAPI);
                        // exit($comprobanteAPIJSON);
                        ($comprobanteAPIJSON);
                        //dd($objComprobanteAnular->id_tipo_comprobante);
                        if ($objComprobanteAnular->id_tipo_comprobante == 3) {
                            //dd($comprobanteAPIJSON);
                            //Boletas
                            $respuestaAPI               = $this->curlRequestAPI($comprobanteAPIJSON, 'summaries');
                            $respuesta = json_decode($respuestaAPI);
                            //consultar estado de tiket de anulación
                            if ($respuesta->success === true) {
                                $objComprobanteAnular->respuesta          = $respuestaAPI;
                                $objComprobanteAnular->enviado            = 1;
                                $objComprobanteAnular->save();
                                // Codificar JSON
                                $data         = json_encode($respuesta->data);
                                $respuestaAPI = $this->curlRequestAPI($data, 'summaries/status');

                                $objComprobanteAnular->respuesta_tiket    = $respuestaAPI;
                                $objComprobanteAnular->save();
                                return true;
                            } else {
                                $objComprobanteAnular->respuesta          = $respuestaAPI;
                                $objComprobanteAnular->enviado            = 0;
                                $objComprobanteAnular->save();
                                return false;
                            }
                        } else {
                            //Facturas
                            $respuestaAPI               = $this->curlRequestAPI($comprobanteAPIJSON, 'voided');
                            $respuesta = json_decode($respuestaAPI);
                            if ($respuesta->success === true) {
                                $objComprobanteAnular->respuesta          = $respuestaAPI;
                                $objComprobanteAnular->enviado            = 1;
                                $objComprobanteAnular->save();
                                // Codificar JSON
                                $data         = json_encode($respuesta->data);
                                $respuestaAPI = $this->curlRequestAPI($data, 'voided/status');

                                $objComprobanteAnular->respuesta_tiket    = $respuestaAPI;
                                $objComprobanteAnular->save();
                                return true;
                            } else {
                                $objComprobanteAnular->respuesta          = $respuestaAPI;
                                $objComprobanteAnular->enviado            = 0;
                                $objComprobanteAnular->save();
                                return false;
                            }
                        }
                    }
                }
            }
        }
    }

    public function SummariesStatus($idCajaComprobantePago)
    {
        if (!$objComprobante = HGJFacturacionElectronicaControl::where([['idComprobantePago', $idCajaComprobantePago], ['enviado', 1], ['tipo_operacion', 2]])->first()) {
            throw new \Exception("No se ha encontrado el comprobante con el ID $idCajaComprobantePago");
        }

        //dd($objComprobante->tipo_operacion);

        if ($objComprobante->tipo_operacion != "2") {
            throw new \Exception("No se ha solicitado la anulacion de este comprobante");
        }

        $respuesta                                        = json_decode($objComprobante->respuesta);
        if (empty($respuesta)) {
            throw new \Exception("No se ha encontrado el comprobante con el ID $idCajaComprobantePago en la facturacion electronica");
        }
        if (!$respuesta->success) {
            throw new \Exception("El comprobante con el ID $idCajaComprobantePago no se envio correctamente");
        }
        // Codificar JSON
        $comprobanteAPIJSON         = json_encode($respuesta->data);
        //        exit($comprobanteAPIJSON);
        $respuestaAPI               = $this->curlRequestAPI($comprobanteAPIJSON, 'summaries/status');
        return $respuestaAPI;
    }

    private function curlRequestAPI($jsonToSend, $route, $idCajero)
    {
        // *****************************************************************
        // *****************************************************************
        // Obtener API KEY DE CAJERO
        // *****************************************************************
        // *****************************************************************

        $empleado   = Empleado::find($idCajero);
        $key        = null;
        if($empleado)
        {
            $key    = $empleado->key_fact;
        }
        $key = $key ?? 'W6HC6ZMAolYDBCl8ZleEulJvTS2hicRV1xToBV0qRVYCmKBgzp';

        // *****************************************************************
        // *****************************************************************

        $curl               = curl_init();
        $configuracion      = app('config')->get('facturacion');
        $endpoint           = $configuracion["endpoint"];
        $endpoint           = $endpoint . $route;
        // $keyAutorization    = $configuracion["key_autorization"];
        $keyAutorization    = $key;

        curl_setopt_array($curl, array(
            CURLOPT_URL             => $endpoint,
            CURLOPT_RETURNTRANSFER  => true,
            CURLOPT_ENCODING        => '',
            CURLOPT_MAXREDIRS       => 10,
            CURLOPT_TIMEOUT         => 0,
            CURLOPT_FOLLOWLOCATION  => true,
            CURLOPT_HTTP_VERSION    => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST   => 'POST',
            CURLOPT_POSTFIELDS      => $jsonToSend,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                "Authorization: Bearer $keyAutorization"
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }
}
