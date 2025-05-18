<?php

namespace Modules\Obstetricia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Obstetricia\Models\BalanceHidrico;

class BalanceHidricoRequest extends FormRequest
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
            'Peso' => 'required|numeric',
            'Sc' => 'nullable|numeric',
            'IdAtencion' => 'required'
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            //'message.required' => 'Existe al menos un Balance sin cerrar',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $this->validarAlta($validator);
                $this->validaBalancesSinCerrar($validator);
            });
        }
    }

    public function validaBalancesSinCerrar($validator){

        $count = BalanceHidrico::where('FechaCierre',null)
                    ->where('IdAtencion',$this->IdAtencion)
                    ->count();
        if($count > 0){
            $validator->errors()->add('message', 'Existe al menos un Balance sin cerrar');
        }
    }

    public function validarAlta($validator){

        if($this->atencion->FechaEgreso){
            $validator->errors()->add('message', 'El Paciente tiene alta');
        }
    }
}
