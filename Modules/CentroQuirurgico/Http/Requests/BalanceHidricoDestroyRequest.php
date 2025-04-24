<?php

namespace Modules\CentroQuirurgico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BalanceHidricoDestroyRequest extends FormRequest
{
    public $balance;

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
        $this->balance = $this->route('bHidrico');
        $rules = [];

        if($this->balance->FechaCierre){
            $rules['message'] = 'required';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'message.required' => 'El Balance ya está cerrado',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

            });
        }
    }
}
