<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PassUserUpdateRequest extends FormRequest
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
        return [
            'pass' => 'min:6|required_with:passConfirm|same:passConfirm',
            'passConfirm' => 'min:6'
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
            'pass.min' => "Debe contener al menos 6 caracteres",
            'pass.required_with' => "Los dos campos son requeridos",
            'pass.same' => "Ambos campos deben coincidir",
            'passConfirm.min' => "Debe contener al menos 6 caracteres",
        ];
    }
}
