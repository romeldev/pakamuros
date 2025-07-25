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
        'Denominacion' => 'required|string|min:5|max:150|unique:sigh.ServicioCatalogo,Denominacion,' . $id . ',IdServicioCatalogo',
        'CodigoSuSalud' => 'required|string|regex:/^\d+$/|min:2|max:15|unique:sigh.ServicioCatalogo,CodigoSuSalud,' . $id . ',IdServicioCatalogo', //regex:/^\d+$/ para validar solo dígitos
        'Servicio' => 'required|string|min:5|max:150',
    ];
    }
}
