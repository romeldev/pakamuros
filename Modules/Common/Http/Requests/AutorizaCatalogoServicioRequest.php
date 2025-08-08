<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AutorizaCatalogoServicioRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'Comentario' => 'required|string|min:10|max:500',
            'Password' => 'required|string|max:100',
        ];

    }
    public function messages(): array
    {
        return [
            'Comentario.required' => 'El motivo es obligatorio',
            'Comentario.min' => 'El motivo debe tener al menos 10 caracteres',
            'Password.required' => 'La contraseña es obligatoria',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
