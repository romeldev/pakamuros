<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NacimientoRequest extends FormRequest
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
            'FechaNacimiento' => 'required|date',
            'EdadSemanas' => 'required|integer',
            'Talla' => 'required|numeric',
            'Peso' => 'required|numeric',
            'IdTipoSexo' => 'required|integer',
            'IdCondicionRN' => 'required|integer',
            'IdAtencion' => 'required|integer',
            'ClamplajeFecha' => 'required|date',
            'NroOrdenHijoEnParto' => 'required|integer',
            'NroOrdenHijo' => 'required|integer',

        ];

        if($this->IdCondicionRN == 2){
            $rules['Diagnosticos'] = 'required|array|min:1';
        }


        return $rules;
    }

    public function messages()
    {
        return [
            'NroOrdenHijoEnParto.required' => 'Obligatorio',
            'NroOrdenHijo.required' => 'Obligatorio',
            'IdTipoSexo.required' => 'Obligatorio',
            'EdadSemanas.required' => 'Obligatorio',
            'Talla.required' => 'Obligatorio',
            'Peso.required' => 'Obligatorio',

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
