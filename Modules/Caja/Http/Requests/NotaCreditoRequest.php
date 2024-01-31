<?php

namespace Modules\Caja\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Caja\Models\CajaDevoluciones;
use Modules\Caja\Rules\NotaCreditoRule;

class NotaCreditoRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'IdGestionCaja' => 'required',
            'IdComprobantePago' => ['required', new NotaCreditoRule()],
            'IdTipoNota' => 'required',
            'motivoNota' => 'required',
        ];
    }

    // public function withValidator($validator)
    // {
    //     $validator->after(function ($validator) {
    //         $doc = CajaDevoluciones::where('idComprobantePago', $this->IdComprobantePago)->first();
    //         if ($doc) {
    //             $validator->errors()->add('IdComprobantePago', 'El comprobante ya tiene una nota de crédito');
    //         }
    //     });
    // }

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
