<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PacienteReportadoRequest extends FormRequest
{

    public function rules()
    {   
       // $id  = ($model = $this->route('pacienteReportado'))? $model->Id: 'NULL';
        $rules = [
            //'Id' => 'required|numeric|unique:PacientesReportados,Id,' . $id.',Id',
            'Observacion'   => 'required',
            'IdPaciente'    => 'required|numeric',
            'IdUsuarioAutoriza'    => 'required|numeric'
        ];
        if ($this->Estado == 3) {
            $rules['Respuesta'] = 'required';
        }
        return $rules;
    }


    public function authorize()
    {
        return true;
    }
}
