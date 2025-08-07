<?php

namespace Modules\His\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\His\Models\HisEstado;

class HisProgramacionDestroyRequest extends FormRequest
{   
    public $Programacion;

    public function rules()
    {   
        $this->Programacion = $this->route('programacion');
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

                if( !$this->validarFirmaDigital($validator)) return;
                if( !$this->validarEstadoRegistros($validator)) return;

            });
        }
    }

    public function validarFirmaDigital($validator)
    {
        if(isset($this->Programacion->DocHojaHis->Firmado)){
            $validator->errors()->add('message', 'La hoja his se encuentra firmada');
            return false;
        }
        return true;
    }

    public function validarEstadoRegistros($validator)
    {   
        $existe = $this->Programacion->HisAtenciones()->where('IdEstado', '!=', HisEstado::ABIERTO)
                    ->exists();
        if($existe){
            $validator->errors()->add('message', 'La hoja his tiene atenciones con estado diferente a << Abierto >>');
            return false;
        }
        return true;
    }
}
