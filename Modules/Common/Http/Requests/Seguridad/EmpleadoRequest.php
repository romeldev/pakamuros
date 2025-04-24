<?php

namespace Modules\Common\Http\Requests\Seguridad;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmpleadoRequest extends FormRequest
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
        $id = ($model = $this->route('empleado'))? $model->IdEmpleado: 'NULL';

        $rules = [
            'IdTipoDocumento' => "required|integer",
            'NroDocumento' => "required|unique:sigh.Empleados,NroDocumento,$id,IdEmpleado,idTipoDocumento,$this->IdTipoDocumento",
            // 'CodigoPlanilla' => "required|unique:sigh.Empleados,CodigoPlanilla,$id,IdEmpleado",
            'Dni' => "required|unique:sigh.Empleados,DNI,$id,IdEmpleado",
            'ApellidoPaterno' => "required",
            'ApellidoMaterno' => "required",
            'Nombres' => "required",
            'Telefono' => "required|digits_between:6,15",
            'Correo' => "required|email",
            'FechaNacimiento' => "required|date",
            'IdTipoEmpleado' => "required|integer",
            'IdCondicionTrabajo' => "required|integer",
            'IdRegimenLaboral' => "required|integer",
            'Usuario' => "required",
            'IdProfesion' => "nullable|integer",
            'IdTipoSexo' => 'required|integer',
            'pais' => 'required|integer',
            'EsMedico' => 'required|boolean',
        ];

        if($this->EsMedico) {
            $idMedico = $this->Medico['IdMedico']?? 'NULL';

            $rules['Medico.Rne'] = "nullable|unique:sigh.Medicos,rne,$idMedico,IdMedico";
            // $rules['Medico.LoteHis'] = "required";
            $rules['Medico.IdColegioHis'] = "required";

            // if($this['Medico.IdColegioHis']!='00'){
            //     $rules['Medico.Colegiatura'] = "required|unique:sigh.Medicos,Colegiatura,$idMedico,IdMedico";
            // }
            if ($this['Medico.IdColegioHis'] != '00') {
                $rules['Medico.Colegiatura'] = [
                    'required',
                    Rule::unique('sigh.Medicos', 'Colegiatura')
                        ->where('IdColegioHis', $this['Medico.IdColegioHis']) // Verifica que sea el mismo colegio
                        ->ignore($idMedico, 'IdMedico') // Ignora el registro actual
                ];
            }

        }

        return $rules;
    }
}
