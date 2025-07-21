<?php

namespace Modules\His\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\His\Models\HisEstado;

class HisDestroyRequest extends FormRequest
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

                //if( !$this->validarFirmaDigital($validator)) return;
                if( !$this->validarEstadoRegistro($validator)) return;

            });
        }
    }

    public function validarFirmaDigital($validator){

        if(isset($this->His->Atencion->Cita->Programacion->DocHojaHis->Firmado)){
            $validator->errors()->add('message', 'La Hoja his de esta atención ya fue firmada');
            return false;
        }

        return true;
        
    }

    public function validarEstadoRegistro($validator)
    {   
        if( $this->His->IdEstado != HisEstado::ABIERTO){
            $message = "El registro ya no puede ser eliminado, tiene estado <<".$this->His->Estado->Descripcion.">>";
            $validator->errors()->add('message', $message);
            return false;
        }
        return true;
    }
}
