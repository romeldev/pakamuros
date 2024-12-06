<?php

namespace Modules\Common\Http\Requests\Seguridad;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Common\Models\Organigrama;
use Modules\Common\Models\TipoArea;

class OrganigramaRequest extends FormRequest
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
        $id = ($model = $this->route('organigrama')) ? $model->IdNodo : null;

        $rules = [
            'Nombre' => 'required|max:100|min:4|unique:sigh.Organigrama,Nombre,'.$id.',IdNodo',
            'IdTipoArea' => 'required|integer',
            'IdPadre' => 'nullable|integer'
        ];

        return $rules;
    }
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Obtener el IdPadre y IdTipoArea del request
            $IdPadre = $this->get('IdPadre');
            $IdTipoArea = $this->get('IdTipoArea');

            if ($IdPadre) {
                // Obtener el nodo padre
                $nodoPadre = Organigrama::find($IdPadre);

                // Validar si se encontró el nodo padre
                if ($nodoPadre) {
                    // Obtener el nivel del nodo padre (usando la relación con TipoArea)
                    $nivelPadre = TipoArea::find($nodoPadre->IdTipoArea)->Nivel ?? null;
                    // Obtener el nivel del nodo hijo (actual)
                    $nivelHijo = TipoArea::find($IdTipoArea)->Nivel ?? null;

                    // Verificar si el nivel del nodo padre es igual o mayor que el nivel del nodo hijo
                    if ($nivelPadre && $nivelHijo && $nivelPadre >= $nivelHijo) {
                        $validator->errors()->add('IdPadre', 'El Área padre debe ser de un nivel superior al área actual.');
                    }
                } else {
                    $validator->errors()->add('IdPadre', 'El nodo padre no existe.');
                }
            }
        });
    }
}
