<?php

namespace Modules\Soporte\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendPrintRequest extends FormRequest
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
            'items' => 'required|array|min:1',
            'items.*.source' => 'required|in:url,file',
            'items.*.content' => 'required',
            'items.*.printer' => 'required',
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
