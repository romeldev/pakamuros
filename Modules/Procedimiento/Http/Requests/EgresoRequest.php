<?php

namespace Modules\Procedimiento\Http\Requests;

use App\SIGH\Models\Maestra\DestinoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Foundation\Http\FormRequest;

class EgresoRequest extends FormRequest
{

    public $orden;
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
        $this->orden = $this->route('orden');
        $rules = [
            'Complicacion' => 'required|boolean',
            'ComplicacionText' => 'required_if:Complicacion,true',
            'Condicion' => 'required',
            'OtraCondicion' => 'required_if:Condicion,OT',
            'ProximaCita' => 'required_if:IdDestinoAtencion,60|nullable',
            
        ];

        if($this->orden->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA){
            $rules['FechaHoraEgreso'] = 'required|date';
            $rules['IdDestinoAtencion'] = 'required|integer';
            $rules['IdCondicionAlta'] = 'required|integer';
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $diagnosticos = $this->orden->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA ? $this->orden->AtencionProcedimiento->DiagnosticosIngresoProc : $this->orden->DiagnosticosIngresoProc;
                // validar que al menos tenga un diagnostico
                if($diagnosticos->count()==0) {
                    $validator->errors()->add('Diagnosticos', 'La atencion no tiene diagnósticos');
                }

            });
        }
    }
}
