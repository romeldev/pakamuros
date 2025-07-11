<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgrupacionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $id = ($model = $this->route('agrupacione')) ? $model->IdAgrupacion : 'NULL';
        
        return [
            'Abreviatura' => 'required|string|max:10|unique:AgrupacionServicio,Abreviatura,' . $id . ',IdAgrupacion',
            'Nombre' => 'required|string|max:100|unique:AgrupacionServicio,Nombre,' . $id . ',IdAgrupacion',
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
