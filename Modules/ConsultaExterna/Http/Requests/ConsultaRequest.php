<?php

namespace Modules\ConsultaExterna\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\SISPRO\Models\Maestra\CondicionMaterna;

class ConsultaRequest extends FormRequest
{

    public $atencion;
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
        $this->atencion = $this->route('atencion');

        $rules = [
            'IdCondicionMaterna' => 'nullable|integer',
        ];

        // if($this->IdCondicionMaterna==CondicionMaterna::GESTANTE) {
        //     $rules['FechaProbableParto'] = 'required|date';
        // }
        // if($this->IdCondicionMaterna==CondicionMaterna::PUERPERA) {
        //     $rules['FechaProbable'] = 'required|date';
        // }
        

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
