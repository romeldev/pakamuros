<?php

namespace App\Http\Requests;

use App\User;
use Illuminate\Foundation\Http\FormRequest;

class PersonalUpdateRequest extends FormRequest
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
            'IdPersonal' => ['required'],
            'ApellidoPaterno' => ['required'],
            'ApellidoMaterno' => ['required'],
            'Nombres' => ['required'],
            'TipoDocumento' => ['required'],
            'NumeroDocumento' => ['required'],
            'Telefono' => ['required'],
            'Profesion' => ['required'],
            'FechaNacimiento' => ['required','date'],
            'FechaIngreso' => ['nullable','date'],
        ];
    }
}
