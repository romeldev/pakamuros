<?php

namespace Modules\Topico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MotivoTopicoRequest extends FormRequest
{
    public $atencion;
    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        //get params FROM URL
        $this->atencion = $this->route('atencion');

        $rules = [
            'Motivo' => 'required',
        ];

        return $rules;
    }
}
