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

            'Situs' => 'required|string',
            'ConcordanciaAV' => 'required|string',
            'ConcordanciaVA' => 'required|string',
            'ComunicacionAO' => 'required|string',
            'ArteriasCoronarias' => 'required|string',
            
            'PartesCorazon' => 'required|array',
            'PartesCorazon.*.Comentario' => 'required|string',
            'Conclusiones' => 'required|string',
        ];

        return $rules;
    }
}
