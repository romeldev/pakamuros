<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpsSighRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $id = ($model = $this->route('upsigh')) ? $model->IdUps : 'NULL';

        return [
        'Denominacion' => 'required|string|min:5|max:100|unique:sigh.Ups,Denominacion,' . $id . ',IdUps',
        'CodigoSuSalud' => 'required|string|min:2|max:15|regex:/^\d+$/|unique:sigh.Ups,CodigoSuSalud,' . $id . ',IdUps', // regex:/^\d+$/ para validar solo dígitos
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
