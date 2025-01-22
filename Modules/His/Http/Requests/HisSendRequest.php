<?php

namespace Modules\His\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\His\Models\HisEstado;

class HisSendRequest extends FormRequest
{   
    public $His;

    public function rules()
    {   
        $this->His = $this->route('his');
        $rules = [
            //'IdAtencion'   => 'required|numeric',
        ];
        return $rules;
    }


    public function authorize()
    {
        return true;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                if( !$this->validarUpdateRegistro($validator)) return;

            });
        }
    }

    public function validarUpdateRegistro($validator)
    {   
        if($this->His->IdEstado == HisEstado::ENVIADO || $this->His->IdCitaMinsa){
            $message = "El registro ya fue enviado a HISMINSA";
            $validator->errors()->add('message', $message);
            return false;
        }
        return true;
    }
}
