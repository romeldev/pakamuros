<?php

namespace Modules\His\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\His\Models\HisAtencion;
use Modules\His\Models\HisEstado;

class HisAllRequest extends FormRequest
{   
    public $His;

    public function prepareForValidation()
    {
        $formatted = [];
        foreach ($this->all() as $item) {
            $registro= (new HisAtencion())->fillRequest($item);
            $formatted[] = json_decode(json_encode($registro), true);
        }
        $this->replace([
            'registros' => $formatted
        ]);
        //$this->merge($formatted);
    }

    public function rules()
    {   
        $this->His = $this->route('his');
        $id = $this->His->Id ?? 'NULL';
        $rules = [
            'registros' => 'required|array',

            'registros.*.IdAtencion'   => 'required|numeric|unique:HisAtenciones,IdAtencion,' . $id . ',Id',
            'registros.*.IdServicio'   => 'required|numeric',
            'registros.*.IdMedico'     => 'required|numeric',
            'registros.*.IdPaciente'   => 'required|numeric',
            'registros.*.IdTipoServicio' => 'required|numeric',
            'registros.*.FechaIngreso'   => 'required',
            'registros.*.IdTipoDoc'      => 'required|numeric',
            'registros.*.NroDocumento'   => 'required',
            'registros.*.NroArchivo'     => 'required',
            'registros.*.IdFinanciamiento' => 'required|numeric',
            'registros.*.IdEtnia'         => 'required|numeric',
            'registros.*.Edad'            => 'required|numeric',
            'registros.*.IdEdad'          => 'required|numeric',
            'registros.*.IdSexo'          => 'required|numeric',
            'registros.*.IdTipoCondicionAlServicio' => 'required',
            'registros.*.IdTipoCondicionALEstab'    => 'required',
            'registros.*.IdCondicionGestante'       => 'nullable|integer',
            'registros.*.FechaUltimaRegla' => 'required_if:registros.*.IdCondicionGestante,'.HisAtencion::GESTANTE,
            //'registros.*.IdPais' => 'required',

            /*'registros.*.PersonalAtiende.IdEmpleado'         => 'required',
            'registros.*.PersonalAtiende.IdTipoDocumento'    => 'required',
            'registros.*.PersonalAtiende.NumeroDocumento'    => 'required',
            'registros.*.PersonalAtiende.IdPais'             => 'required',
            'registros.*.PersonalAtiende.IdProfesion'        => 'required',
            'registros.*.PersonalAtiende.IdCondicion'        => 'required',

            'registros.*.PersonalRegistra.IdEmpleado'         => 'required',
            'registros.*.PersonalRegistra.IdTipoDocumento'    => 'required',
            'registros.*.PersonalRegistra.NumeroDocumento'    => 'required',
            'registros.*.PersonalRegistra.IdPais'             => 'required',
            'registros.*.PersonalRegistra.IdProfesion'        => 'required',
            'registros.*.PersonalRegistra.IdCondicion'        => 'required',*/

            'registros.*.Actividades'               => 'required|array',
            'registros.*.Actividades.*.Codigo'      => 'required',
            'registros.*.Actividades.*.TipoDx'      => 'required',
            'registros.*.Actividades.*.TipoItem'    => 'required',
            'registros.*.Actividades.*.Orden'       => 'required',

        ];
        return $rules;
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
{
    return [
        'registros.*.FechaUltimaRegla.required_if' => 'La fecha de última regla es obligatoria cuando la paciente está gestando.',
        //'registros.*.PersonalAtiende.IdPais.required' => 'Debe seleccionar un país para el personal que atiende.',
        //'registros.*.PersonalRegistra.IdPais.required' => 'Debe seleccionar un país para el personal que registra.',
    ];
}

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                //if( !$this->validarUpdateRegistro($validator)) return;

            });
        }
    }

    public function validarUpdateRegistro($validator)
    {   
        if(optional($this->His)->IdEstado == HisEstado::ENVIADO || optional($this->His)->IdCitaMinsa){
            $message = "El registro ya fue enviado a HISMINSA";
            $validator->errors()->add('message', $message);
            return false;
        }/*else if($this->His->IdEstado == HisEstado::CERRADO){
            $message = "El registro ya está cerrado";
            $validator->errors()->add('message', $message);
            return false;
        }*/
        return true;
    }


}
