<?php

namespace Modules\Caja\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class  ComprobanteStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "NroSerie"              => "required",
            "NroComprobante"        => "required",
            "RazonSocial"           => "required",
            "RUC"                   => "required",
            "ImporteExonerado"      => "nullable",
            "PagoCuenta"            => "required",
            "SubTotal"              => "required",
            "IGV"                   => "required",
            "Total"                 => "required|gt:0",
            "Efectivo"              => "required",
            "FechaCobranza"         => "nullable",
            "TipoCambio"            => "nullable",
            "Observaciones"         => "nullable|max:300",
            "IdTipoComprobante"     => "required",
            "IdCuentaAtencion"      => "nullable",
            "IdEstadoComprobante"   => "required",
            "IdGestionCaja"         => "required",
            "IdTipoPago"            => "required",
            "IdTipoOrden"           => "nullable",
            "Dctos"                 => "required",
            "IdPaciente"            => "nullable",
            "IdCajero"              => "nullable",
            "idTurno"               => "required",
            "idCaja"                => "required",
            "idFormaPago"           => "required",
            "idFarmacia"            => "nullable",
            "Exoneraciones"         => "required",
            "Adelantos"             => "required",
            "idTipoFinanciamiento"  => "required",
            "detalles"              => "array",
            //DATOS ADICIONALES
            "fact_doc_id_receptor"  => "required",
            "nro_doc_receptor"      => "required",
            "razon_social_receptor" => "required",
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function attributes()
    {
        return [
            'caja_id'       => 'Caja',
            'turno_id'      => 'Turno',
            'RUC'           => 'N°Documento',
        ];
    }
}
