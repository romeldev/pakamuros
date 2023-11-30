<?php

namespace Modules\Programas\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HistoriaMaternaBasalesRequest extends FormRequest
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
        $rules = [
            'PesoTalla.Peso' => 'required|numeric|gte:30',
            'PesoTalla.Talla' => 'required|numeric|gte:50',

            'TipoSangre.Grupo' => 'required',
            'TipoSangre.Rh' => 'required|integer',

            'Fum.Fpp' => 'required|date',

            'ExamenFisico.Clinico' => 'required|integer',
            'ExamenFisico.Mamas' => 'required|integer',
            'ExamenFisico.CuelloUterino' => 'required|integer',
            'ExamenFisico.Pelvis' => 'required|integer',
            'ExamenFisico.Odonto' => 'required|integer',
        ];

        return $rules;
    }
}
