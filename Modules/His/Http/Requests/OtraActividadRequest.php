<?php

namespace Modules\His\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OtraActividadRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {   

        $rules = [
            'IdAtencion'   => 'required|numeric',
            'IdProducto'   => [
                'required','numeric',
                Rule::unique('OtrasActividades')->where(function ($query) {
                    return $query->where('IdAtencion', request('IdAtencion'));
                })->ignore($this->Id),
            ],
            'IdSubclasificacionDx'   => 'required|numeric',
        ];
        return $rules;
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
