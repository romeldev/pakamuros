<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Maestra\DestinoAtencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\SISPRO\Models\Maestra\CondicionMaterna;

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
            'IdCondicionMaterna' => 'nullable|integer',
        ];

        if($this->IdDestinoAtencion) {
            if($destinoAtencion = DestinoAtencion::find($this->IdDestinoAtencion)) {
                if($destinoAtencion->Codigo == 'C' || $destinoAtencion->Codigo == 'R') {
                    $rules['IdTipoReferencia'] = 'required|integer';
                    $rules['IdEstablecimiento'] = 'required|integer';
                    $rules['NroReferencia'] = 'nullable|digits_between:0,8';
                    // $rules['Observaciones'] = 'nullable';
                }
            }
        }


        if($this->atencion->AtencionDiagnosticos->count()==0) {
            $rules['Atencion_Diagnosticos'] = ['required'];
        }

        // // if($this->atencion->GestantePeriodo->Entrevista->Fpp==null) {
        // //     $rules['Atencion_FechaParto'] = ['required'];
        // // }

        if($this->atencion->idCondicionMaterna == CondicionMaterna::GESTANTE) {
            if($this->atencion->GestantePeriodo->EgSem==null) {
                $rules['Atencion_Edad_Gestacional'] = ['required'];
            }

            if($this->atencion->GestantePeriodo->Fpp==null) {
                $rules['Atencion_Fecha_Problable_Parto'] = ['required'];
            }
        }

        if($this->atencion->GestanteControl->IdControl) {
            if($this->atencion->GestanteControl->Numero==null) {
                $rules['Atencion_N°_CPN'] = ['required'];
            }

            if($this->atencion->GestanteControl->AlturaUterina==null) {
                $rules['Atencion_Altura_Uterina'] = ['required'];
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
                    $validator->errors()->add('Diagnosticos', 'La atencion no tiene diagnósticos');
                }

                // Cuando la atencion "EsMaterna" validar que tenga 

                // validar que la atencion tenga algun tipo de recurso consumido (medicamentos, apoyo_dx, solicitudes_procedimientos, solicitudes)


            });
        }
    }
}
