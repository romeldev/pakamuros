<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveRecibirEstanciaRequest extends FormRequest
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
            'IdCama'=> 'required',
            'IdEstancia' => 'required',
            'ConOxigeno' => ['required', 'boolean'],
            'ConVentilador' => ['required', 'boolean'],
            'EquipoMulti' => ['required', 'boolean'],
            'MonitorFetal' => ['required', 'boolean'],
            'BombaInfusion' => ['required', 'boolean'],
            'IdCamasConOxigeno' => ['required_if:ConOxigeno,1', 'integer', 'nullable'],
            'IdCamasConVentilador' => ['required_if:ConVentilador,1', 'integer', 'nullable'],
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                // if($this->IdEspecialidadSolicitante==$this->IdEspecialidadSolicitada){
                //     $validator->errors()->add('IdEspecialidadSolicitada', 'La especialidad solicitada no puede ser igual a la especialidad solicitante');
                // }
            });
        }
    }
}
