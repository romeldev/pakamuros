<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HistoriaEmergenciaRequest extends FormRequest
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
            'IdMedico' => 'required',
            // 'Rams' => 'required',
            // 'Transfusiones' => 'required',
            'IdDestinoAtencion' => 'nullable|integer',
            'FechaAlta' => 'nullable|date',
        ];

        if($this->ProcMedQuir){
            $rules['ProcMedQuir.*'] = 'required';
        }

        if($this->Tratamiento){
            $rules['Tratamiento.*'] = 'required';
        }

        return $rules;
    }
}
