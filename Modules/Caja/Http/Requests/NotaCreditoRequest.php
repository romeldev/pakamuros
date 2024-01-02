<?php

namespace Modules\Caja\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Caja\Rules\NotaCreditoRule;

class NotaCreditoRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'IdGestionCaja' => 'required',
            'IdComprobantePago' => ['required', new NotaCreditoRule()],
            'IdTipoNota' => 'required',
            'motivoNota' => 'required',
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
            'IdGestionCaja' => 'Gestión de Caja',
            'IdComprobantePago' => 'Comprobante de Pago',
            'IdTipoNota' => 'Tipo de Nota',
            'motivoNota' => 'Motivo de Nota',
        ];
    }
}
