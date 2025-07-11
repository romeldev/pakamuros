<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TipoCamaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = ($model = $this->route('tipocama')) ? $model->IdTipoCama : null;

        if ($this->isMethod('post')) {
            return [
                'IdTipoCama' => 'required|integer|unique:sigh.TiposCama,IdTipoCama',
                'Descripcion' => 'required|string|max:20|unique:sigh.TiposCama,Descripcion',
            ];
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            return [
                'Descripcion' => 'required|string|max:20|unique:sigh.TiposCama,Descripcion,' . $id . ',IdTipoCama',
            ];
        }

        return [];
    }
}
