<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsultaFiliacionSisRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'TipoBusqueda' => 'required',
        ];

        if($this->TipoBusqueda=='PorDocumento'){
            $rules['TipoDocumento'] = 'required';
            $rules['NroDocumento'] = 'required';
        }else if($this->TipoBusqueda=='PorIdPaciente'){
            $rules['IdPaciente'] = 'required';
        }else{
            $rules['Tabla'] = 'required';
            $rules['TipoFormato'] = 'required';
            $rules['Disa'] = 'required';
            $rules['NroContrato'] = 'required';
            // $rules['Correlativo'] = 'required';
        }

        return $rules;
    }
}
