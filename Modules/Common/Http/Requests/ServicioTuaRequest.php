<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServicioTuaRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $id = ($model = $this->route('serviciostua')) ? $model->IdServicio : 'NULL';

        return [
            'Nombre' => 'required|string|max:200|unique:ServicioTua,Nombre,' . $id . ',IdServicio',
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
