<?php

namespace Modules\Common\Http\Requests;

use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Foundation\Http\FormRequest;

class ServicioRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {

        #$id = ($model = $this->route('servicio'))? $model->IdEspecialidad: 'NULL';

        $rules = [
            'IdTipoServicio' => 'required|integer',
            'IdDepartamento' => 'required|integer',

            'IdUps' => 'required|integer',
            'IdServicioCatalogo' => 'required|integer',

            'Nombre' => 'required',
            #'Nombre' => "required|unique:sigh.Especialidades,Nombre,$id,IdEspecialidad",
            'MedicoNoMedico' => 'required',

            'TiempoPromedioAtencion' => 'nullable',
            'Piso' => 'nullable|integer',
            'IdUpsHis' => 'nullable|integer',
        ];

        if(TipoServicio::CONSULTA_EXTERNA == $this->IdTipoServicio){
            $rules['EspecialidadCE.IdProductoConsulta']  = 'required';
            $rules['EspecialidadCE.IdProductoInterconsulta']  = 'required';
        }

        return $rules;
    }
}
