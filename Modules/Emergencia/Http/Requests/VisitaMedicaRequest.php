<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VisitaMedicaRequest extends FormRequest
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
            'IdAtencion' => 'required',
            'IdServicio' => 'required',
            'IdMedico' => 'required',
            'Fecha' => 'required|date',

            'Subjetivo' => 'required',
            'Objetivo' => 'required',
            'Apreciacion' => 'required',
            // 'Evolucion' => 'required',

            // 'Plan',

            // 'EFGeneral',
            // 'EFRespiratorio',
            // 'EFCardiovascular',
            // 'EFAbdomen',
            // 'EFNeurologico',
            // 'EFGenitourinario',
            // 'EFGenitouterino',
        ];

        return $rules;
    }
}
