<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpsSaludRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización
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
        $id = ($model = $this->route('upssalud')) ? $model->IdServicioCatalogo : 'NULL';

        return [
        'Denominacion' => 'required|string|max:100|unique:sigh.ServicioCatalogo,Denominacion,' . $id . ',IdServicioCatalogo',
        'CodigoSuSalud' => 'required|string|min:2|max:10|regex:/^\d+$/|unique:sigh.ServicioCatalogo,CodigoSuSalud,' . $id . ',IdServicioCatalogo', //regex:/^\d+$/ para validar solo dígitos
        'Servicio' => 'required|string',
    ];
    }
}
