<?php

namespace Modules\Obstetricia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Foundation\Http\FormRequest;

class NotaObstetricia2Request extends FormRequest
{
    public $atencion;
    
    public function authorize()
    {
        return true;
    }


    public function rules()
    {   
        $this->atencion = Atencion::find($this->IdAtencion);
        $rules = [
            //  'IdMedico' => 'required|integer',
        ];

       

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $this->validarAlta($validator);
            });
        }
    }

    public function validarAlta($validator){
        if($this->atencion->FechaEgreso){
            $validator->errors()->add('message', 'El Paciente tiene alta');
        }
    }



 



}
