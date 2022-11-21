<?php

namespace App\Http\Controllers\Facturacion;

use App\Http\Controllers\Controller;
use Modules\Caja\Models\CajaGestion;
use Modules\Caja\Models\Caja;
use Modules\Caja\Models\CajaComprobantePago;
use App\Models\Facturacion\Empleado;
use App\Models\Facturacion\Paciente;
use App\Models\Facturacion\Proveedor;

class IntegracionFacturacionFarmaciaController extends Controller
{
    public function newInvoice($idCajaComprobantePago)
    {
        //        $idCajaComprobantePago              = 1109;
        $objComprobante = CajaComprobantePago::find($idCajaComprobantePago);

        if (empty($objComprobante)) {
            throw new \Exception("No se ha encontrado el comprobante con el ID $idCajaComprobantePago");
        }

        $cajero = Empleado::find($objComprobante->IdCajero);

        // DATOS GENERALES
        $comprobanteAPI = array();
        $comprobanteAPI["serie_documento"] = $objComprobante->NroSerie;
        $comprobanteAPI["numero_documento"] = intval($objComprobante->NroDocumento);
        $comprobanteAPI["fecha_de_emision"] = $objComprobante->fechaEmision->format('Y-m-d');
        $comprobanteAPI["hora_de_emision"] = $objComprobante->fechaEmision->format('H:i:s');
        $comprobanteAPI["codigo_tipo_operacion"] = "0101";
        $comprobanteAPI["codigo_tipo_documento"] = ($objComprobante->IdTipoComprobante == 2) ? "01" : "03";
        $comprobanteAPI["codigo_tipo_moneda"] = "PEN";
        $comprobanteAPI["fecha_de_vencimiento"] = $objComprobante->fechaEmision->format('Y-m-d');
        $comprobanteAPI["numero_orden_de_compra"] = $objComprobante->IdComprobantePago;

        // DATOS DEL PACIENTE
        $cliente = array();

        if (!empty($objComprobante->RUC)) {
            // Comprobante emitido con factura
            $objProveedor = needle(Proveedor::where('Ruc', $objComprobante->RUC)->first());
            $cliente["codigo_tipo_documento_identidad"] = "6";
            $cliente["numero_documento"] = $objProveedor->Ruc ?? $objComprobante->RUC;
            $cliente["apellidos_y_nombres_o_razon_social"] = $objProveedor->RazonSocial ?? $objComprobante->RazonSocial;
            $cliente["codigo_pais"] = "PE";
            $cliente["ugibeo"] = "60801";
            $cliente["direccion"] = $objProveedor->direccion;
            $cliente["correo_electronico"] = $objProveedor->email;
            $cliente["telefono"] = null;
        } else if (!empty($objComprobante->IdPaciente)) {
            $objPaciente = Paciente::find($objComprobante->IdPaciente);
            switch ($objPaciente->IdDocIdentidad) {
                case 1:
                    {
                        $cliente["codigo_tipo_documento_identidad"] = "1";
                        $cliente["numero_documento"] = $objPaciente->NroDocumento ?? $objComprobante->DNI;
                    }
                    break;
                case 2:
                    {
                        $cliente["codigo_tipo_documento_identidad"] = "4";
                        $cliente["numero_documento"] = $objPaciente->NroDocumento;
                    }
                    break;
                case 3:
                    {
                        $cliente["codigo_tipo_documento_identidad"] = "7";
                        $cliente["numero_documento"] = $objPaciente->NroDocumento;
                    }
                    break;
                case null:
                    {
                        if ($objComprobante->Total > 700)
                        {
                            $cliente["codigo_tipo_documento_identidad"] = "1";
                            $cliente["numero_documento"] = $objComprobante->DNI;
                            $cliente["apellidos_y_nombres_o_razon_social"] = $objComprobante->RazonSocial;
                            $cliente["codigo_pais"] = "PE";
                            $cliente["ugibeo"] = "60801";
                            $cliente["direccion"] = "-";
                            $cliente["correo_electronico"] = null;
                            $cliente["telefono"] = null;
                        }
                        else
                        {
                            goto LINEDEFAULT;
                        }
                    }
                    break;
                LINEDEFAULT:
                default:
                {
                    $cliente["codigo_tipo_documento_identidad"] = "0";
                    $cliente["numero_documento"] = "99999999";
                    $cliente["apellidos_y_nombres_o_razon_social"] = $objComprobante->RazonSocial;
                    $cliente["codigo_pais"] = "PE";
                    $cliente["ugibeo"] = "60801";
                    $cliente["direccion"] = "-";
                    $cliente["correo_electronico"] = null;
                    $cliente["telefono"] = null;
                }
            }

            if (in_array($objPaciente->IdDocIdentidad, ["1", "4", "7"])) {
                $cliente["apellidos_y_nombres_o_razon_social"] = $objPaciente->nombre_completo;
                $cliente["codigo_pais"] = "PE";
                $cliente["ugibeo"] = "60801";
                $cliente["direccion"] = $objPaciente->DireccionDomicilio;
                $cliente["correo_electronico"] = null;
                $cliente["telefono"] = $objPaciente->Telefono;
            }
        } else {
            if (strlen($objComprobante->DNI ?? '') == 8) {
                $cliente["codigo_tipo_documento_identidad"] = "1";
                $cliente["numero_documento"] = $objComprobante->DNI;
            } else {
                dd($objComprobante->DNI);
                $cliente["codigo_tipo_documento_identidad"] = "0";
                $cliente["numero_documento"] = "99999999";
            }

            $cliente["apellidos_y_nombres_o_razon_social"] = $objComprobante->RazonSocial;
            $cliente["codigo_pais"] = "PE";
            $cliente["ugibeo"] = "60801";
            $cliente["direccion"] = "-";
            $cliente["correo_electronico"] = null;
            $cliente["telefono"] = null;
        }

        $comprobanteAPI["datos_del_cliente_o_receptor"] = $cliente;

        //DATOS DE DESCUENTO (OPCIONAL - Solo enviar cuando existe descuento)
        if ($objComprobante->Exoneraciones > 0.00) {
            $descuentoRest = array();
            $descuentoRest["codigo"] = "02";
            $descuentoRest["descripcion"] = "DESCUENTO GLOBAL QUE AFECTA LA BASE IMPONIBLE";
            $descuentoRest["factor"] = round($objComprobante->Exoneraciones / $objComprobante->SubTotal, 2);
            $descuentoRest["monto"] = round($objComprobante->Exoneraciones, 2);

            // SISGALENPLUS tiene una particularidad: Guarda los datos de manera diferente para boleta que para factura
            // Para boleta el subtotal incluye la exoneracion o descuento.
            // Para factura el subtotal no incluye la exoneracion o descuento.
            // 2 = Factura en SISGALENPLUS
            if ($objComprobante->IdTipoComprobante == 2) {
                $descuentoRest["base"] = $objComprobante->SubTotal + $objComprobante->Exoneraciones;
            } else {
                $descuentoRest["base"] = $objComprobante->SubTotal;
            }

            $comprobanteAPI["descuentos"][] = $descuentoRest;
        }


        // MONTOS TOTALES
        $totalesRest = array();
        // ######################################################################################
        // Solo enviar si existe un descuento registrado
        if ($objComprobante->Exoneraciones > 0.00) {
            $totalesRest["total_descuentos"] = $objComprobante->Exoneraciones;
        }
        // ######################################################################################

        $totalesRest["total_exportacion"] = 0.00;
        $totalesRest["total_operaciones_gravadas"] = 0.00;

        // SISGALENPLUS tiene una particularidad: Guarda los datos de manera diferente para boleta que para factura
        // Para boleta el subtotal incluye la exoneracion o descuento.
        // Para factura el subtotal no incluye la exoneracion o descuento.
        // 2 = Factura en SISGALENPLUS
        if ($objComprobante->IdTipoComprobante == 2) {
            $totalesRest["total_operaciones_inafectas"] = $objComprobante->SubTotal + $objComprobante->Exoneraciones;
        } else {
            $totalesRest["total_operaciones_inafectas"] = $objComprobante->SubTotal;
        }

        $totalesRest["total_operaciones_exoneradas"] = 0.00;
        $totalesRest["total_operaciones_gratuitas"] = 0.00;
        $totalesRest["total_igv"] = 0.00;
        $totalesRest["total_impuestos"] = 0.00;
        $totalesRest["total_valor"] = $objComprobante->Total;
        $totalesRest["total_venta"] = $objComprobante->Total;
        $comprobanteAPI["totales"] = $totalesRest;


        // ITEMS DE CADA PRODUCTO
        $objDetalles = CajaComprobantePago::detalleComprobanteFarmacia($objComprobante->NroSerie, $objComprobante->NroDocumento);
        $itemsRest = array();

        foreach ($objDetalles as $objDetalle) {
            $item_codigo_interno = 'F-' . $objDetalle->Codigo;
            $item_descripcion = $objDetalle->NombreProducto;
            $item_codigo_producto_sunat = null;
            $item_unidad_de_medida = "NIU";
            $item_cantidad = $objDetalle->cantidad;
            $item_valor_unitario = $objDetalle->PrecioUnitario;
            $item_codigo_tipo_precio = "01";
            $item_precio_unitario = $objDetalle->PrecioUnitario;
            $item_codigo_tipo_afectacion_igv = "30";
            $item_total_base_igv = $objDetalle->cantidad * $objDetalle->PrecioUnitario;
            $item_porcentaje_igv = 18.00;
            $item_total_igv = 0.00;
            $item_total_impuestos = 0.00;
            $item_total_valor_item = $objDetalle->cantidad * $objDetalle->PrecioUnitario;
            $item_total_item = $objDetalle->cantidad * $objDetalle->PrecioUnitario;
            $itemsRest[] =
                [
                    'codigo_interno' => $item_codigo_interno,
                    'descripcion' => $item_descripcion,
                    'codigo_producto_sunat' => $item_codigo_producto_sunat,
                    'unidad_de_medida' => $item_unidad_de_medida,
                    'cantidad' => $item_cantidad,
                    'valor_unitario' => $item_valor_unitario,
                    'codigo_tipo_precio' => $item_codigo_tipo_precio,
                    'precio_unitario' => $item_precio_unitario,
                    'codigo_tipo_afectacion_igv' => $item_codigo_tipo_afectacion_igv,
                    'total_base_igv' => $item_total_base_igv,
                    'porcentaje_igv' => $item_porcentaje_igv,
                    'total_igv' => $item_total_igv,
                    'total_impuestos' => $item_total_impuestos,
                    'total_valor_item' => $item_total_valor_item,
                    'total_item' => $item_total_item
                ];
        }
        $comprobanteAPI["items"] = $itemsRest;

        // :: PAGOS ::
        $pagosRest = array();
        $pagosRest["codigo_metodo_pago"] = "01";
        $pagosRest["codigo_destino_pago"] = null;
        $pagosRest["referencia"] = "EFECT";
        $pagosRest["monto"] = $objComprobante->Total;
        $comprobanteAPI["pagos"][] = $pagosRest;

        // :: DATOS ADICIONALES
        $objDetalle = $objDetalles[0];
        $adicional_idCajero = "ID Cajero: {$objDetalle->IdCajero}";
        $adicional_idCajaGestion = "ID Gestión Caja: {$objComprobante->IdGestionCaja}";
        $adicional_nombreCaja = "Nombre caja: {$objDetalle->nombreCaja}";
        $adicional_usuarioDespacho = "Usuario caja: {$cajero->Nombres} {$cajero->ApellidoPaterno} {$cajero->ApellidoMaterno}";
        $comprobanteAPI["informacion_adicional"] = "$adicional_idCajero|$adicional_idCajaGestion|$adicional_nombreCaja|$adicional_usuarioDespacho";

        // Codificar JSON
        $comprobanteAPIJSON = json_encode($comprobanteAPI);
        //        exit($comprobanteAPIJSON);
        $respuestaAPI = $this->curlRequestAPI($comprobanteAPIJSON, 'documents', $objDetalle->IdCajero);
        return $respuestaAPI;
    }

    public function newCreditNote($idCajaComprobantePago, $idTipoNota, $motivo, $idCajero, $idGestionCaja)
    {
        //        $idCajaComprobantePago              = 1109;
        $objComprobante = CajaComprobantePago::find($idCajaComprobantePago);

        if (empty($objComprobante)) {
            throw new \Exception("No se ha encontrado el comprobante con el ID $idCajaComprobantePago");
        }

        // OBTENER DATOS DE CAJA
        $cajero = Empleado::find($idCajero);
        $gestionCaja = CajaGestion::find($idGestionCaja);
        $caja = Caja::find($gestionCaja->IdCaja);

        // Crear serie de nota de crédito acorde a la serie del documento oficial
        $letraComprobante = substr($objComprobante->NroSerie, 0, 1);
        $nroComprobante = substr($objComprobante->NroSerie, -2);

        // Crear serie nota de credito
        $serieNota = $letraComprobante . 'C' . $nroComprobante;


        // DATOS GENERALES ---------------------------------------------------------------------------------------------
        $comprobanteAPI = array();
        $comprobanteAPI["serie_documento"] = $serieNota;
        $comprobanteAPI["numero_documento"] = "#";
        $comprobanteAPI["fecha_de_emision"] = date('Y-m-d');
        $comprobanteAPI["hora_de_emision"] = date('H:i:s');
        $comprobanteAPI["codigo_tipo_documento"] = "07";
        $comprobanteAPI["codigo_tipo_nota"] = $idTipoNota;
        $comprobanteAPI["motivo_o_sustento_de_nota"] = $motivo;
        $comprobanteAPI["codigo_tipo_moneda"] = "PEN";
        $comprobanteAPI["numero_orden_de_compra"] = $objComprobante->IdComprobantePago;

        // DOCUMENTO AFECTADO
        $documentoAfectado                                      = array();
        $documentoAfectado["serie_documento"]                   = $objComprobante->NroSerie;
        $documentoAfectado["numero_documento"]                  = intval($objComprobante->NroDocumento);
        $documentoAfectado["codigo_tipo_documento"]             = ($objComprobante->IdTipoComprobante == 2) ? "01" : "03";
        $comprobanteAPI["documento_afectado"]                   = $documentoAfectado;

        // DATOS DEL PACIENTE ------------------------------------------------------------------------------------------
        $cliente = array();

        if (!empty($objComprobante->RUC)) {
            // Comprobante emitido con factura
            $objProveedor = needle(Proveedor::where('Ruc', $objComprobante->RUC)->first());
            $cliente["codigo_tipo_documento_identidad"] = "6";
            $cliente["numero_documento"] = $objProveedor->Ruc  ?? $objComprobante->RUC;;
            $cliente["apellidos_y_nombres_o_razon_social"] = $objProveedor->RazonSocial  ?? $objComprobante->RazonSocial;;
            $cliente["codigo_pais"] = "PE";
            $cliente["ugibeo"] = "60801";
            $cliente["direccion"] = $objProveedor->direccion;
            $cliente["correo_electronico"] = $objProveedor->email;
            $cliente["telefono"] = null;

        } else if (!empty($objComprobante->IdPaciente)) {
            $objPaciente = Paciente::find($objComprobante->IdPaciente);


            switch ($objPaciente->IdDocIdentidad) {
                case 1:
                    {
                        $cliente["codigo_tipo_documento_identidad"] = "1";
                        $cliente["numero_documento"] = $objPaciente->NroDocumento;
                    }
                    break;
                case 2:
                    {
                        $cliente["codigo_tipo_documento_identidad"] = "4";
                        $cliente["numero_documento"] = $objPaciente->NroDocumento;
                    }
                    break;
                case 3:
                    {
                        $cliente["codigo_tipo_documento_identidad"] = "7";
                        $cliente["numero_documento"] = $objPaciente->NroDocumento;
                    }
                    break;
                default:
                {
                    $cliente["codigo_tipo_documento_identidad"] = "0";
                    $cliente["numero_documento"] = "99999999";
                    $cliente["apellidos_y_nombres_o_razon_social"] = $objComprobante->RazonSocial;
                    $cliente["codigo_pais"] = "PE";
                    $cliente["ugibeo"] = "60801";
                    $cliente["direccion"] = "-";
                    $cliente["correo_electronico"] = null;
                    $cliente["telefono"] = null;
                }
            }

            if (in_array($objPaciente->IdDocIdentidad, ["1", "4", "7"])) {
                $cliente["apellidos_y_nombres_o_razon_social"] = $objPaciente->nombre_completo;
                $cliente["codigo_pais"] = "PE";
                $cliente["ugibeo"] = "60801";
                $cliente["direccion"] = $objPaciente->DireccionDomicilio;
                $cliente["correo_electronico"] = null;
                $cliente["telefono"] = $objPaciente->Telefono;
            }
        } else {


            if (strlen($objComprobante->DNI ?? '') == 8) {
                $cliente["codigo_tipo_documento_identidad"] = "1";
                $cliente["numero_documento"] = $objComprobante->DNI;
            } else {
                $cliente["codigo_tipo_documento_identidad"] = "0";
                $cliente["numero_documento"] = "99999999";
            }

            $cliente["apellidos_y_nombres_o_razon_social"] = $objComprobante->RazonSocial;
            $cliente["codigo_pais"] = "PE";
            $cliente["ugibeo"] = "60801";
            $cliente["direccion"] = "-";
            $cliente["correo_electronico"] = null;
            $cliente["telefono"] = null;
        }

        $comprobanteAPI["datos_del_cliente_o_receptor"] = $cliente;

        // TOTALES ----------------------------------------------------------------------------------------
        $totalesRest = array();
        // ######################################################################################
        // Solo enviar si existe un descuento registrado
//        if ($objComprobante->Exoneraciones > 0.00) {
//            $totalesRest["total_descuentos"] = $objComprobante->Exoneraciones;
//        }
        // ######################################################################################

        $totalesRest["total_exportacion"] = 0.00;
        $totalesRest["total_operaciones_gravadas"] = 0.00;

        // SISGALENPLUS tiene una particularidad: Guarda los datos de manera diferente para boleta que para factura
        // Para boleta el subtotal incluye la exoneracion o descuento.
        // Para factura el subtotal no incluye la exoneracion o descuento.
        // 2 = Factura en SISGALENPLUS
        if ($objComprobante->IdTipoComprobante == 2) {
            $totalesRest["total_operaciones_inafectas"] = $objComprobante->SubTotal + $objComprobante->Exoneraciones;
        } else {
            $totalesRest["total_operaciones_inafectas"] = $objComprobante->SubTotal;
        }

        $totalesRest["total_operaciones_exoneradas"] = 0.00;
        $totalesRest["total_operaciones_gratuitas"] = 0.00;
        $totalesRest["total_igv"] = 0.00;
        $totalesRest["total_impuestos"] = 0.00;
        $totalesRest["total_valor"] = $objComprobante->Total;
        $totalesRest["total_venta"] = $objComprobante->Total;
        $comprobanteAPI["totales"] = $totalesRest;

        // ITEMS DE CADA PRODUCTO --------------------------------------------------------------------------------------
        $objDetalles = CajaComprobantePago::detalleComprobanteFarmacia($objComprobante->NroSerie, $objComprobante->NroDocumento);
        $itemsRest = array();

        foreach ($objDetalles as $objDetalle) {
            $item_codigo_interno = 'F-' . $objDetalle->Codigo;
            $item_descripcion = $objDetalle->NombreProducto;
            $item_codigo_producto_sunat = null;
            $item_unidad_de_medida = "NIU";
            $item_cantidad = $objDetalle->cantidad;
            $item_valor_unitario = $objDetalle->PrecioUnitario;
            $item_codigo_tipo_precio = "01";
            $item_precio_unitario = $objDetalle->PrecioUnitario;
            $item_codigo_tipo_afectacion_igv = "30";
            $item_total_base_igv = $objDetalle->cantidad * $objDetalle->PrecioUnitario;
            $item_porcentaje_igv = 18.00;
            $item_total_igv = 0.00;
            $item_total_impuestos = 0.00;
            $item_total_valor_item = $objDetalle->cantidad * $objDetalle->PrecioUnitario;
            $item_total_item = $objDetalle->cantidad * $objDetalle->PrecioUnitario;
            $itemsRest[] =
                [
                    'codigo_interno' => $item_codigo_interno,
                    'descripcion' => $item_descripcion,
                    'codigo_producto_sunat' => $item_codigo_producto_sunat,
                    'unidad_de_medida' => $item_unidad_de_medida,
                    'cantidad' => $item_cantidad,
                    'valor_unitario' => $item_valor_unitario,
                    'codigo_tipo_precio' => $item_codigo_tipo_precio,
                    'precio_unitario' => $item_precio_unitario,
                    'codigo_tipo_afectacion_igv' => $item_codigo_tipo_afectacion_igv,
                    'total_base_igv' => $item_total_base_igv,
                    'porcentaje_igv' => $item_porcentaje_igv,
                    'total_igv' => $item_total_igv,
                    'total_impuestos' => $item_total_impuestos,
                    'total_valor_item' => $item_total_valor_item,
                    'total_item' => $item_total_item
                ];
        }
        $comprobanteAPI["items"] = $itemsRest;


        // DATOS ADICIONALES -------------------------------------------------------------------------------------------
        $objDetalle                                 = $objDetalles[0];
        $adicional_idCajero                         = "ID Cajero: {$idCajero}";
        $adicional_idCajaGestion                    = "ID Gestión Caja: {$idGestionCaja}";
        $adicional_nombreCaja                       = "Nombre caja: {$caja->Descripcion}";
        $adicional_usuarioDespacho                  = "Usuario caja: {$cajero->nombre_completo}";
        $comprobanteAPI["informacion_adicional"]    = "$adicional_idCajero|$adicional_idCajaGestion|$adicional_nombreCaja|$adicional_usuarioDespacho";
        if (isset($objComprobante->paciente)) {
            $adicional_nombrepaciente =  "Nombre Paciente: ".needle($objComprobante->paciente)->FullName;
            $adicional_docpaciente =  "Doc. Paciente: ".needle($objComprobante->paciente)->NroDocumento;
            $comprobanteAPI["informacion_adicional"] .= "|$adicional_nombrepaciente|$adicional_docpaciente";
        }
        $comprobanteAPI["informacion_adicional"] .= "|Observaciones: $objComprobante->Observaciones";

        // ACCIONES ----------------------------------------------------------------------------------------------------
        $acciones = array();
        $acciones["formato_pdf"] = "ticket";
        $comprobanteAPI["acciones"]    = $acciones;


        // Codificar JSON ----------------------------------------------------------------------------------------------
        $comprobanteAPIJSON         = json_encode($comprobanteAPI);
        $respuestaAPI               = $this->curlRequestAPI($comprobanteAPIJSON, 'documents', $idCajero);
        return $respuestaAPI;
    }

    private function curlRequestAPI($jsonToSend, $route, $idCajero)
    {
        // *****************************************************************
        // *****************************************************************
        // Obtener API KEY DE CAJERO
        // *****************************************************************
        // *****************************************************************
        dd($jsonToSend);

        $empleado = Empleado::find($idCajero);
        $key = null;
        if ($empleado) {
            $key = $empleado->key_fact;
        }
        $key = $key ?? $configuracion["key_autorization"] ?? 'W6HC6ZMAolYDBCl8ZleEulJvTS2hicRV1xToBV0qRVYCmKBgzp';

        // *****************************************************************
        // *****************************************************************

        $curl = curl_init();
        $configuracion = app('config')->get('facturacion');
        $endpoint = $configuracion["endpoint"];
        $endpoint = $endpoint . $route;
        // $keyAutorization    = $configuracion["key_autorization"];
        $keyAutorization = $key;

        curl_setopt_array($curl, array(
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $jsonToSend,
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
