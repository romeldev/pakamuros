<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HisColegioRequest extends FormRequest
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

    public function rules()
    {
        $id = ($model = $this->route('hiscolegio')) ? $model->IdColegio : 'NULL';

        return [
            'Descripcion' => 'required|string|max:100|unique:HisColegios,Descripcion,' . $id . ',IdColegio',
            'CodigoRefcon' => 'required|max:10|unique:HisColegios,CodigoRefcon,' . $id . ',IdColegio',
    ];
    }

}
