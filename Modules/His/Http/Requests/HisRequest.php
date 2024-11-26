<?php

namespace Modules\His\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HisRequest extends FormRequest
{

    public function rules()
    {   

        $rules = [
            'IdAtencion'   => 'required|numeric',
            'IdServicio'   => 'required|numeric',
            'IdMedico'   => 'required|numeric',
            'IdPaciente'   => 'required|numeric',
            'IdTipoServicio'   => 'required|numeric',
            'FechaIngreso'   => 'required',
            'IdTipoDoc'   => 'required|numeric',
            'NroDocumento' => 'required',
            'NroArchivo' => 'required',
            'IdFinanciamiento' => 'required|numeric',
            'IdEtnia' => 'required|numeric',
            'Edad' => 'required|numeric',
            'IdEdad' => 'required|numeric',
            'IdSexo' => 'required|numeric',
            //'Pc' => 'required',
            //'Pab' => 'required',
            //'Peso' => 'required',
            //'Talla' => 'required',
            //'Hb' => 'required',
            'IdTipoCondicionAlServicio' => 'required',
            'IdTipoCondicionALEstab' => 'required',
            //'NumeroAfiliacion' => 'required', // opcional
            //'IdUps' => 'required'
            //'FechaUltimaRegla' => 'required', no obligatorio
            //'IdCondicionGestante' => 'required|integer'
            'IdPais' => 'required',// opcional
            //'IdEstablecimiento' => 'required', ----
            //'IdEstablecimientoPaciente' => 'required', ----

            //'IdFlag' => 'required', // paciente
            //'fgdiag' => 'required', // cita

            'PersonalAtiende.IdEmpleado' => 'required',
            'PersonalAtiende.IdTipoDocumento' => 'required',
            'PersonalAtiende.NumeroDocumento' => 'required',
            'PersonalAtiende.IdPais' => 'required', // opcional
            'PersonalAtiende.IdTipoEmpleado' => 'required',
            'PersonalAtiende.IdCondicion' => 'required',

            'PersonalRegistra.IdEmpleado' => 'required',
            'PersonalRegistra.IdTipoDocumento' => 'required',
            'PersonalRegistra.NumeroDocumento' => 'required',
            'PersonalRegistra.IdPais' => 'required', // opcional
            'PersonalRegistra.IdTipoEmpleado' => 'required',
            'PersonalRegistra.IdCondicion' => 'required',

            'Actividades' => 'required|array',
            'Actividades.*.Codigo' => 'required',
            'Actividades.*.TipoDx' => 'required',
            'Actividades.*.TipoItem' => 'required',
            'Actividades.*.Orden' => 'required',

        ];
        return $rules;
    }


    public function authorize()
    {
        return true;
    }
}
