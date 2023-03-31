<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EstanciaDeleteRequest extends FormRequest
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

        ];
        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $estancia = $this->route('estancia');
                if( $estancia->evoluciones->count()) {
                    $validator->errors()->add('evoluciones', 'No se puede eliminar la derivacion porque ya tiene evoluciones en el servicio actual');
                }
            });
        }
    }
}
