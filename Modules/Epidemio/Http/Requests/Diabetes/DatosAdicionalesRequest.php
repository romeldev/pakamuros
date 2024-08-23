<?php

namespace Modules\Epidemio\Http\Requests\Diabetes;

use Illuminate\Foundation\Http\FormRequest;

class DatosAdicionalesRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'IdMedicoTratante'    => 'required',
            'CmpMedicoTratante'    => 'required',
            'IdProfesionalCompleto'    => 'required',
            'IdColegioProfCompleto'    => 'required',
            'ColegiaturaProf'    => 'required',
            'Observaciones'    => 'nullable',
        ];
        return $rules;
    }

    public function attributes()
    {
        return [
            'IdMedicoTratante'    => 'Médico tratante',
            'CmpMedicoTratante'    => 'CMP Médico tratante',
            'IdProfesionalCompleto'    => 'Profesional completo',
            'ColegiaturaProf'    => 'Colegiatura profesional',
            'Observaciones'    => 'Observaciones',
        ];
    }
}
