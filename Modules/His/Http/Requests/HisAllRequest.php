<?php

namespace Modules\His\Http\Requests;

use App\Models\Atencion;
use App\SIGH\Models\Common\Servicio;
use Illuminate\Foundation\Http\FormRequest;
use Modules\His\Models\HisAtencion;

class HisAllRequest extends FormRequest
{   
    public $His;
    public $Atencion;

    public function prepareForValidation()
    {   
        $servicio = Servicio::with(['Especialidad'])->find($this[0]['IdServicioIngreso']);
        $IdUps = $servicio->Especialidad->IdUpsHis;
        $formatted = [];
        foreach ($this->all() as $item) {
            $registro= (new HisAtencion())->fillRequest($item, $IdUps);
            $formatted[] = json_decode(json_encode($registro), true);
        }
        $this->replace([
            'registros' => $formatted
        ]);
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

                if( !$this->validarFirmaDigital($validator)) return;

            });
        }
    }

    public function validarFirmaDigital($validator){

        $this->Atencion = Atencion::with(['Cita.Programacion.DocHojaHis'])->find($this->registros[0]['IdAtencion']);
        if(isset($this->Atencion->Cita->Programacion->DocHojaHis->Firmado)){
            $validator->errors()->add('message', 'La Hoja his de esta programación ya fue firmada');
            return false;
        }

        return true;
        
    }

}
