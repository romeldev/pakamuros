<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovimientoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public static function rulesStoreConsumoInterno()
    {
        return [
            'id_tipo_movimiento' => "required",
            'comprobante' => 'nullable|string',
            'id_tipo_receta' => "required",
            'receta' => "required",
            'id_contenedor' => "required",
            'cantidad' => "required",
            'tipo_destino' => "required",
            'id_servicio_actual' => "required",
            "registra_carta" => "required",
            'id_carta_garantia' => "nullable",
            'cmp_medico' => "required",
            'nom_medico' => "required",
            'cod_cie10' => "required",
            'des_cie10' => "required",
            'id_tipo_propietario' => "required",
            'n_iden_propietario' => "required",
            'nom_propietario' => "required"
        ];
    }

    public static function rulesStoreConsumoDonacion()
    {
        return [
            'id_tipo_movimiento' => "required",
            'guia_sismed' => "required",
            'guia_siga' => "required",
            'id_contenedor' => "required",
            'cantidad' => "required",
            'tipo_destino' => "required",
            'id_servicio_actual' => "nullable",
            'ubicacion_actual' => 'nullable',
            'id_tipo_propietario' => "required",
            'n_iden_propietario' => "required",
            'nom_propietario' => "required",
        ];
    }

    public static function rulesStoreConsumoVenta()
    {
        return [
            'id_tipo_movimiento' => "required",
            'comprobante' => 'required',
            'id_tipo_receta' => "required",
            'receta' => "required",
            'id_contenedor' => "required",
            'cantidad' => "required",
            'tipo_destino' => "required",
            'id_servicio_actual' => "nullable",
            'ubicacion_actual' => 'nullable',
            "registra_carta" => "required",
            'id_carta_garantia' => "nullable",
            'cmp_medico' => "required",
            'nom_medico' => "required",
            'cod_cie10' => "required",
            'des_cie10' => "required",
            'id_tipo_propietario' => "required",
            'n_iden_propietario' => "required",
            'nom_propietario' => "required"
        ];
    }

    public static function rulesStoreConsumoTransferencia()
    {
        return [
            'id_tipo_movimiento' => "required",
            'guia_sismed' => "required",
            'guia_siga' => "required",
            'id_contenedor' => "required",
            'cantidad' => "required",
            'tipo_destino' => "required",
            'id_servicio_actual' => "nullable",
            'ubicacion_actual' => 'nullable',
            'id_tipo_propietario' => "required",
            'n_iden_propietario' => "required",
            'nom_propietario' => "required",
        ];
    }

    public static function rulesStoreIngresoOrdenCompra()
    {
        return [
            'id_tipo_movimiento' => "required",
            'guia_remision' => "required",
            'comprobante' => "required",
            'orden_compra' => "required",
            'ppa' => "required",
            'id_contenedor' => "required",
            'cantidad' => "required",
            'mover_origen' => "required",
            'id_tipo_propietario' => "required",
            'n_iden_propietario' => "required",
            'nom_propietario' => "required",
        ];
    }

    public static function rulesStoreIngresoDonacion()
    {
        return [
            'id_tipo_movimiento' => "required",
            'guia_remision' => "required",
            'ppa' => "required",
            'guia_siga' => "required",
            'id_contenedor' => "required",
            'cantidad' => "required",
            'mover_origen' => "required",
            'id_tipo_propietario' => "required",
            'n_iden_propietario' => "required",
            'nom_propietario' => "required",
        ];
    }

    public static function rulesStoreIngresoTransferencia()
    {
        return [
            'id_tipo_movimiento' => "required",
            'guia_remision' => "required",
            'ppa' => "required",
            'guia_siga' => "required",
            'id_contenedor' => "required",
            'cantidad' => "required",
            'mover_origen' => "required",
            'id_tipo_propietario' => "required",
            'n_iden_propietario' => "required",
            'nom_propietario' => "required",
        ];
    }

    public static function rulesStoreIngresoProduccion()
    {
        return [

        ];
    }

    public static function rulesUpdateConsumo()
    {
        return [
            //
        ];
    }

    public static function rulesUpdateIngreso()
    {
        return [
            //
        ];
    }

    public static function attributesMovimiento()
    {
        return [
            'id_tipo_movimiento' => "tipo de movimiento",
            'receta' => "receta",
            'comprobante' => "comprobante",
            'guia_sismed' => "guía SISMED",
            'guia_siga' => "guía SIGA (PECOSA)",
            'id_contenedor' => "contenedor",
            'cantidad' => "cantidad",
            'tipo_destino' => "tipo de destino",
            'id_servicio_actual' => "servicio",
            'ubicacion_actual' => "dirección",
            'fecha' => "fecha",
            'hora' => "hora",
            'id_tipo_receta' => "tipo de receta",
            'registra_carta' => "registra carta",
            'id_carta_garantia' => "carta de garantía",
            'cmp_medico' => "CMP",
            'nom_medico' => "médico",
            'cod_cie10' => "codigo CIE10",
            'des_cie10' => "descripcion",
            'n_iden_propietario' => "número de documento",
            'nom_propietario' => "nombre",
            'id_tipo_propietario' => "tipo de propietario",
            'observacion' => "observación",
            'mover_origen' => "mover a origen",
            'guia_produccion' => "guía de producción",
            'ppa' => "PPA",
            'orden_compra' => "orden de compra",
            'guia_remision' => "guía de remisión"
        ];
    }
    public static function messagesMovimiento(){
        return [
            'cantidad.required' => 'El campo cantidad es requerido',
            'cantidad.gt'       => 'El valor ingresado debe ser mayor a 0',
            'cantidad.lte'      => 'El valor ingresadod ebe ser menor o igual al del contenedor'
        ];
    }
}
