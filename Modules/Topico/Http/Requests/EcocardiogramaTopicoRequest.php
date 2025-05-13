<?php

namespace Modules\Topico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EcocardiogramaTopicoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = ($model = $this->route('ecocardiograma'))? $model->IdEcocardiograma : 'NULL';

        $rules = [
            'IdAtencion' => 'required|integer',
            'Conclusiones' => 'required|string',
        ];

        return $rules;
    }
}
