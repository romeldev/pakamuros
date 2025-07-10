<?php

namespace Modules\Procedimiento\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnularOrdenRequest extends FormRequest
{

    public $orden;

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        $this->orden = $this->route('orden');

        $rules = [
            'IdOrden' => 'required',
            'Motivo' => 'required',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                if($this->orden->EsConsultaExterna) $validator->errors()->add('message', 'Orden pertence a consulta externa');
                if($this->orden->TieneEgreso) $validator->errors()->add('message', 'Orden tiene egreso');
                if($this->orden->RecetasFarm->count() > 0) $validator->errors()->add('message', 'Orden tiene recetas asociadas');
                if($this->orden->solicitudesAnato->count() > 0) $validator->errors()->add('message', 'Orden tiene solicitudes de anatopatología');
            });    
        }
    }
}
