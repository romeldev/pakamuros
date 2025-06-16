<?php

namespace Modules\Refcon\Http\Requests;

use App\SIGH\Models\Maestra\OrigenAtencion;
use Illuminate\Foundation\Http\FormRequest;

class RecibirCitaByAtencionRequest extends FormRequest
{   
    public $atencion;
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
        $this->atencion  = $this->route('atencion');
        $rules = [
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                if($this->atencion->IdOrigenAtencion != OrigenAtencion::CONSULTA_EXTERNA_REFERENCIA) {
                    $validator->errors()->add('message', 'La Cita no tiene origen referencia');
                }

                if(isset($this->atencion->DatosAdicionales->CitaRefcon->IdRecibirCita)) {
                    $validator->errors()->add('message', 'La Cita ya fue enviada al refcon');
                }
            });
        }
    }
}
