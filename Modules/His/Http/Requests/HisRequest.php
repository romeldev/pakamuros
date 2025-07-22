<?php

namespace Modules\His\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\ValidationException;
use Modules\His\Models\HisAtencion;
use Modules\Common\Models\Empleado;
use App\Models\Atencion;

class HisRequest extends FormRequest
{   
    public $His;

    public function rules()
    {   
        $this->His = $this->route('his');
        $id = $this->His->Id ?? 'NULL';
        $rules = [
            'IdAtencion'   => 'required|numeric|unique:HisAtenciones,IdAtencion,'.$id.',Id',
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
            //'NumeroAfiliacion' => 'required',
            'IdUps' => 'required',
            'IdCondicionGestante' => 'nullable|integer',
            'FechaUltimaRegla' => 'required_if:IdCondicionGestante,'.HisAtencion::GESTANTE,
            'IdPais' => 'required',
            //'IdEstablecimiento' => 'required', ----
            //'IdEstablecimientoPaciente' => 'required', ----

            //'IdFlag' => 'required', // paciente
            //'fgdiag' => 'required', // cita

            'PersonalAtiende.IdEmpleado' => 'required',
            'PersonalAtiende.IdTipoDocumento' => 'required',
            'PersonalAtiende.NumeroDocumento' => 'required',
            'PersonalAtiende.IdPais' => 'required',
            'PersonalAtiende.IdProfesion' => 'required',
            'PersonalAtiende.IdCondicion' => 'required',

            /*'PersonalRegistra.IdEmpleado' => 'required',
            'PersonalRegistra.IdTipoDocumento' => 'required',
            'PersonalRegistra.NumeroDocumento' => 'required',
            'PersonalRegistra.IdPais' => 'required',
            'PersonalRegistra.IdProfesion' => 'required',
            'PersonalRegistra.IdCondicion' => 'required',*/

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
        $empleado = Empleado::with(['PaisProcedencia','TipoDocumento','TipoEmpleado','CondicionEmpleado'])->find(auth()->id());

        $errors = new MessageBag();

        if (!isset($empleado->TipoDocumento->CodigoHIS)) {
            $errors->add('DuenioRegistro', 'Debe asignar el código HIS al tipo de documento del dueño del registro.');
        }

        if (!$empleado->pais) {
            $errors->add('DuenioRegistro', 'Debe asignar el País del dueño del registro.');
        }

        if (!isset($empleado->TipoEmpleado->TipoEmpleadoHIS)) {
            $errors->add('DuenioRegistro', 'Debe asignar el tipo de empleado HIS al dueño del registro.');
        }

        if (!isset($empleado->CondicionEmpleado->IdCondicionHis)) {
            $errors->add('DuenioRegistro', 'Debe asignar la condición HIS del dueño del registro.');
        }

        if ($errors->isNotEmpty()) {
            throw ValidationException::withMessages($errors->toArray());
        }


        return true;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                if( !$this->validarFirmaDigital($validator)) return;
                //if( !$this->validarUpdateRegistro($validator)) return;
                if( $this->validarLabsNumericos($validator));

            });
        }
    }

    public function validarFirmaDigital($validator){

        if(!isset($this->His->Id)){
            $atencion = Atencion::with(['Cita.Programacion.DocHojaHis'])->find($this->IdAtencion);
            if(isset($atencion->Cita->Programacion->DocHojaHis->Firmado)){
                $validator->errors()->add('message', 'La Hoja his de esta atención ya fue firmada');
                return false;
            }
        }

        return true;
        
    }

    public function validarUpdateRegistro($validator)
    {   
        if(optional($this->His)->IdCitaMinsa && optional($this->His)->Accion != HisAtencion::ACCION_ACTUALIZAR){
            $message = "El registro ya fue enviado a HISMINSA";
            $validator->errors()->add('message', $message);
            return false;
        }
        return true;
    }

    public function validarLabsNumericos($validator){
        $actividades = $this->input('Actividades', []);
        foreach ($actividades as $index => $actividad) {
            if (isset($actividad['Lab1']['Codigo']) && $actividad['Lab1']['Codigo'] == 999999 && $actividad['Lab1']['Estado'] == '1') {
                if (!isset($actividad['LabsNumericos'][0])) {
                    $validator->errors()->add("Actividades.$index.Lab1", 'Ingresar Lab Numérico');
                }
            }

            if (isset($actividad['Lab2']['Codigo']) && $actividad['Lab2']['Codigo'] == 999999 && $actividad['Lab2']['Estado'] == '1') {
                if (!isset($actividad['LabsNumericos'][1])) {
                    $validator->errors()->add("Actividades.$index.Lab2", 'Ingresar Lab Numérico');
                }
            }

            if (isset($actividad['Lab3']['Codigo']) && $actividad['Lab3']['Codigo'] == 999999 && $actividad['Lab3']['Estado'] == '1') {
                if (!isset($actividad['LabsNumericos'][2])) {
                    $validator->errors()->add("Actividades.$index.Lab3", 'Ingresar Lab Numérico');
                }
            }
        }
    }

}
