<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Maestra\DestinoAtencion;
use Illuminate\Foundation\Http\FormRequest;

class TriajeDestroyRequest extends FormRequest
{

    public $atencion;

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $this->atencion = $this->route('triaje')->atencion;

        $rules = [];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                if($this->atencion->FechaEgreso) {
                    $validator->errors()->add('message', 'El Paciente ya fue atendido');  
                }
                
                if($this->atencion->AtencionDiagnosticos->count() >0) {
                    $validator->errors()->add('message', 'La Atención ya tiene diagnóstico');
                }

                if($this->atencion->otrasActividades->count() >0) {
                    $validator->errors()->add('message', 'La Atención ya tiene actividad His');
                }
                
            });
        }
    }
}
