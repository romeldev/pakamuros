<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RefColegiosRequest extends FormRequest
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
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        $id = ($model = $this->route('refcolegio')) ? $model->Codigo : 'NULL';

        return [
            'Descripcion' => 'required|string|max:100|unique:RefColegios,Descripcion,' . $id . ',Codigo',
            'Codigo' => 'required|string|max:10|regex:/^\d+$/|unique:RefColegios,Codigo,' . $id . ',Codigo', // regex:/^\d+$/ para validar solo digitos
    ];
    }
}
