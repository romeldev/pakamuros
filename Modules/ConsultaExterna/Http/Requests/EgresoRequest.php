<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Maestra\DestinoAtencion;
use Illuminate\Foundation\Http\FormRequest;

class EgresoRequest extends FormRequest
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
        $this->atencion = $this->route('atencion');

        $rules = [
            // 'FechaHoraEgreso' => 'required|date|after:'. $atencion->FechaHoraIngreso->format('Y-m-d H:i'),
            'FechaHoraEgreso' => 'required|date',
            'IdDestinoAtencion' => 'required|integer',
        ];

        if($this->IdDestinoAtencion) {
            if($destinoAtencion = DestinoAtencion::find($this->IdDestinoAtencion)) {
                if($destinoAtencion->Codigo == 'C' || $destinoAtencion->Codigo == 'R') {
                    $rules['IdTipoReferencia'] = 'required|integer';
                    $rules['IdEstablecimiento'] = 'required|integer';
                    $rules['NroReferencia'] = 'nullable|string|max:20';
                    // $rules['NroReferencia'] = 'nullable|digits_between:0,8';
                    // $rules['Observaciones'] = 'nullable';
                }
            }


        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                // validar que al menos tenga un diagnostico
                if($this->atencion->AtencionDiagnosticos->count()==0) {

                    if($this->atencion->otrasActividades->count() == 0){
                        $validator->errors()->add('Diagnosticos', 'La atencion no tiene diagnósticos');
                    }
                        
                }

                // validar que la atencion tenga algun tipo de recurso consumido (medicamentos, apoyo_dx, solicitudes_procedimientos, solicitudes)


            });
        }
    }
}
