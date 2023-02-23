<?php

namespace Modules\Caja\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComprobanteStoreRequest extends FormRequest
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
            "ImporteExonerado"      => "required",
            "PagoCuenta"            => "required",
            "SubTotal"              => "required",
            "IGV"                   => "required",
            "Total"                 => "required",
            "Efectivo"              => "required",
            "FechaCobranza"         => "required",
            "TipoCambio"            => "required",
            "Observaciones"         => "required",
            "IdTipoComprobante"     => "required",
            "IdCuentaAtencion"      => "required",
            "IdEstadoComprobante"   => "required",
            "IdGestionCaja"         => "required",
            "IdTipoPago"            => "required",
            "IdTipoOrden"           => "required",
            "Dctos"                 => "required",
            "IdPaciente"            => "required",
            "IdCajero"              => "required",
            "idTurno"               => "required",
            "idCaja"                => "required",
            "idFormaPago"           => "required",
            "idFarmacia"            => "required",
            "Exoneraciones"         => "required",
            "Adelantos"             => "required",
            "idTipoFinanciamiento"  => "required",
            "detalles"              => "required",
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
            'caja_id' => 'Caja',
            'turno_id' => 'Turno',
        ];
    }
}
