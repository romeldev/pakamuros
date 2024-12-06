<?php

namespace Modules\Common\Http\Requests\Seguridad;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class TipoAreaRequest extends FormRequest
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
        $id = ($model = $this->route('tipoarea')) ? $model->IdTipoArea : null;

        $rules = [
            'Descripcion' => 'required|max:100|min:5|unique:sigh.TipoArea,Descripcion,'.$id.',IdTipoArea',
            'Estado' => 'required',
            'Nivel' => 'required'
        ];
        // Validación personalizada para asegurarse de que solo haya un TipoArea con Nivel 1
        if ($this->input('Nivel') == 1) {
            $rules['Nivel'] = [
                'required',
                function ($attribute, $value, $fail) use ($id) {
                    // Verifica si ya hay un registro con Nivel 1 excluyendo el registro actual
                    $count = DB::table('SIGH.dbo.TipoArea')
                        ->where('Nivel', 1)
                        ->where('IdTipoArea', '!=', $id) // Excluir el registro actual al editar
                        ->count();

                    if ($count > 0) {
                        $fail('Ya existe un TipoArea con Nivel 1.');
                    }
                }
            ];
        }
        return $rules;
    }
}
