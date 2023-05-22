<?php

namespace App\Http\Requests;

use App\User;
use Illuminate\Foundation\Http\FormRequest;

class ExamenPlantillaUpdateRequest extends FormRequest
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
        return [
            'IdExamenPlantilla' => ['nullable'],
            'Descripcion'       => ['required', 'string', 'max:255','unique:ExamenPlantillas,Descripcion,'.$this->request->get('IdExamenPlantilla').',IdExamenPlantilla'],
            'IdAreaLaboratorio' => ['required', 'integer'],
            'Estado'            => ['required'],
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
            'Descripcion.unique' => "Esta plantilla ya ah sido registrada",
        ];
    }
}
