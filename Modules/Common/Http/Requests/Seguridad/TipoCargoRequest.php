<?php

namespace Modules\Common\Http\Requests\Seguridad;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class TipoCargoRequest extends FormRequest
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
        // Obtener el ID del modelo desde la ruta o definirlo como NULL si es creación
        $id = ($model = $this->route('tipocargo')) ? $model->idTipoCargo : null;

        $rules = [
            'Cargo' => 'required|max:100|min:4|unique:sigh.TiposCargo,Cargo,'.$id.',idTipoCargo',
        ];

        return $rules;
    }
}
