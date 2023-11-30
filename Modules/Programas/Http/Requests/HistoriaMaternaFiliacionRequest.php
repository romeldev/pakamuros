<?php

namespace Modules\Programas\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HistoriaMaternaFiliacionRequest extends FormRequest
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
            'Filiacion.IdTipoDocumento' => 'required|integer',
            'Filiacion.NroDocumento' => 'required',
            'Filiacion.Direccion' => 'required',
            'Filiacion.IdDistrito' => 'required|integer',
            'Filiacion.IdLocalidad' => 'nullable|integer',
            'Filiacion.IdTipoOcupacion' => 'required|integer',
            'Filiacion.IdGradoInstruccion' => 'required|integer',
            'Filiacion.IdEstadoCivil' => 'required|integer',

            'Filiacion.Correo' => 'nullable|email',
            'Filiacion.Telefono' => 'nullable|digits_between:6,15',
            'Filiacion.Edad' => 'nullable|digits_between:6,15',
            'Filiacion.Edad' => 'nullable|integer',
            'Filiacion.AniosAprobados' => 'nullable|integer',
        ];

        return $rules;
    }
}
