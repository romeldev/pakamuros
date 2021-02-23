<?php

namespace App\Http\Controllers\Facturacion;

use App\Http\Controllers\Controller;
use App\Models\Facturacion\FarmMovimiento;
use App\Models\Facturacion\Paciente;
use Illuminate\Http\Request;

class IntegracionFacturacionFarmaciaController extends Controller
{
    public function newInvoiceApi($idCajaComprobantePago)
    {
        //        $idCajaComprobantePago              = 1109;
        $objMovimiento                    = FarmMovimiento::find($idCajaComprobantePago);
        $objComprobante = FarmMovimiento::movimientoVentas($objMovimiento->MovNumero);
        $objComprobanteDetalles = FarmMovimiento::detallesMovimientoVentas($objMovimiento->MovNumero);
        dd($objComprobanteDetalles);

        if (empty($objComprobante)) {
            throw new \Exception("No se ha encontrado el comprobante con el ID $idCajaComprobantePago");
        }

        // DATOS GENERALES
        $comprobanteAPI                                         = array();
        $documento = explode("-", $objMovimiento->DOcumentoNumero);
        $comprobanteAPI["serie_documento"]                      = $documento[0];
        $comprobanteAPI["numero_documento"]                     = intval($documento[1]);
        $comprobanteAPI["fecha_de_emision"]                     = $objMovimiento->fechaCreacion->format('Y-m-d');
        $comprobanteAPI["hora_de_emision"]                      = $objMovimiento->fechaCreacion->format('H:i:s');
        $comprobanteAPI["codigo_tipo_operacion"]                = "0101";
        $comprobanteAPI["codigo_tipo_documento"]                = ($objMovimiento->DocumentoIdtipo == 16) ? "01" : "03";
        $comprobanteAPI["codigo_tipo_moneda"]                   = "PEN";
        $comprobanteAPI["fecha_de_vencimiento"]                 = $objMovimiento->fechaCreacion->format('Y-m-d');
        $comprobanteAPI["numero_orden_de_compra"]               = $objMovimiento->MovNumero;

        // DATOS DEL PACIENTE
        $cliente                                                = array();

        if (!empty($objComprobante->idPaciente)) {
            $objPaciente                                        = Paciente::find($objComprobante->idPaciente);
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
            $cliente["apellidos_y_nombres_o_razon_social"]      = $objComprobanteDetalles[0]['Nombres'] . $objComprobanteDetalles[0]['ApellidoPaterno']. $objComprobanteDetalles[0]['ApellidoMaterno'];
            $cliente["codigo_pais"]                             = "PE";
            $cliente["ugibeo"]                                  = "60801";
            $cliente["direccion"]                               = "-";
            $cliente["correo_electronico"]                      = null;
            $cliente["telefono"]                                = null;
        }

        $comprobanteAPI["datos_del_cliente_o_receptor"] = $cliente;

        $totalesRest                                        = array();

        $totalesRest["total_operaciones_exoneradas"]       = 0.00;
        $totalesRest["total_operaciones_gratuitas"]        = 0.00;
        $totalesRest["total_igv"]                          = 0.00;
        $totalesRest["total_impuestos"]                    = 0.00;
        $totalesRest["total_valor"]                        = $objMovimiento->Total;
        $totalesRest["total_venta"]                        = $objMovimiento->Total;
        $comprobanteAPI["totales"]                         = $totalesRest;


        // ITEMS DE CADA PRODUCTO
        $itemsRest    = array();

        foreach ($objComprobanteDetalles as $objDetalle) {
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
        $respuestaAPI               = $this->curlRequestAPI($comprobanteAPIJSON, 'documents');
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

    private function curlRequestAPI($jsonToSend, $route)
    {
        $curl               = curl_init();
        $configuracion      = app('config')->get('facturacion');
        $endpoint           = $configuracion["endpoint"];
        $endpoint           = $endpoint . $route;
        $keyAutorization    = $configuracion["key_autorization"];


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
