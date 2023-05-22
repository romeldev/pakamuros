<?php

namespace App\Http\Requests;

use App\User;
use Illuminate\Foundation\Http\FormRequest;

class PruebaUpdateRequest extends FormRequest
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
        $IdEmpleado = $this->request->get('IdEmpleado');
        User::Validar($IdEmpleado);

        $tieneValorReferencial = $this->request->get('TieneValorReferencial');
        $tipoValorReferencial = $this->request->get('TipoValorReferencial');
        $reglaMinValRef = ['nullable'];
        $reglaMaxValRef = ['nullable'];
        if ( $tieneValorReferencial && $tipoValorReferencial === 'mayorQue') {
            $reglaMinValRef = ['required','numeric'];
        }
        if ( $tieneValorReferencial && $tipoValorReferencial === 'rango') {
            $reglaMinValRef = ['required','numeric'];
            $reglaMaxValRef = ['required','numeric'];
        }
        if ( $tieneValorReferencial && $tipoValorReferencial === 'menorQue') {
            $reglaMaxValRef = ['required','numeric'];
        }
        return [
            'IdPrueba' => ['required'],
            'Descripcion' => ['required'],
            'Medida' => ['nullable'],
            'Orden' => ['required','numeric'],
            'TieneValorReferencial' => ['required'],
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
        ];
    }
}
