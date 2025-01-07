<?php

namespace Modules\Laboratorio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PruebaPlantillaStoreRequest extends FormRequest
{
    public function rules()
    {
        $tieneValorReferencial = $this->request->get('TieneValorReferencial');
        $tipoValorReferencial = $this->request->get('TipoValorReferencial');
        $reglaMinValRef = ['nullable'];
        $reglaMaxValRef = ['nullable'];
        if ( $tieneValorReferencial && $tipoValorReferencial != 'menorQue') {
            $reglaMinValRef = ['required','numeric'];
        }
        if ( $tieneValorReferencial && $tipoValorReferencial != 'mayorQue') {
            $reglaMaxValRef = ['required','numeric'];
        }


        return [
            'IdPrueba' => ['nullable'],
            'Descripcion' => ['required','unique:LabPruebaPlantillas,Descripcion'],
            'Medida' => ['nullable'],
            'TieneValorReferencial' => ['required'],
            'Orden' => ['required','numeric'],
            'TipoValorReferencial' =>  $tieneValorReferencial ? ['required'] : ['nullable'],
            'MinimoValorReferencial' => $reglaMinValRef,
            'MaximoValorReferencial' => $reglaMaxValRef,
            'TipoCampo' => ['required'],
            'DatosCombo' => $this->request->get('TipoCampo') == 'combo' ? ['required'] : ['nullable'],
            'IdEmpleado' => ['nullable'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'DatosCombo.required' => "Las opciones a mostrar son obligatorias cuando se selecciona el tipo de respuesta 'Opciones'",
            'Descripcion.unique' => "Esta prueba ya ah sido registrada",
            'Orden.required' => "El campo prioridad es requerido",
        ];
    }
}
