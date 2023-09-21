<?php

namespace Modules\Facturacion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrdenServicioRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        $rules = [
            'IdPuntoCarga' => 'required|integer',
            'IdPaciente' => 'required|integer',
            'IdCuentaAtencion' => 'required|integer',
            'IdServicioPaciente' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
            'IdFuenteFinanciamiento' => 'required|integer',
            // 'FechaCreacion' => 'required',
            // 'IdUsuario' => 'required',
            'FechaDespacho' => 'required|date',
            // 'IdUsuarioDespacho' => 'required',
            'IdEstadoFacturacion' => 'required|integer',
            'FechaHoraRealizaCpt' => 'required|date',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                
            });
        }
    }
}
