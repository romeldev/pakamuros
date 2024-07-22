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
            'IdUsuarioCompleto'    => 'required',
            'ColegioUsuario'    => 'required',
            'Observaciones'    => 'nullable',
        ];
        return $rules;
    }

    public function attributes()
    {
        return [
            'IdMedicoTratante'    => 'Médico tratante',
            'CmpMedicoTratante'    => 'CMP Médico tratante',
            'IdUsuarioCompleto'    => 'Usuario completo',
            'ColegioUsuario'    => 'Colegio de usuario',
            'Observaciones'    => 'Observaciones',
        ];
    }
}
