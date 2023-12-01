<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\OrigenAtencion;
use Illuminate\Foundation\Http\FormRequest;

class AdmisionRequest extends FormRequest
{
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
        $rules = [
            'IdProgramacion' => 'required',
            'IdTipoServicio' => 'required',
            'IdOrigenAtencion' => 'required',
            'IdEspecialidad' => 'required',
            'IdServicioIngreso' => 'required',
            'IdMedicoIngreso' => 'required',
            'FechaIngreso' => 'required|date',
            'IdTipoConsulta' => 'required',
            'IdTipoEdad' => 'required',
            'Edad' => 'required|integer|gte:0',

            'IdFuenteFinanciamiento' => 'required',
            'IdTipoFinanciamiento' => 'required',
        ];

        if($this->IdTipoFinanciamiento== TipoFinanciamiento::SIS) {
            $rules['IdSiaSis'] = 'required';
        }

        if($this->IdTipoReferenciaOrigen) {
            $rules['IdEstablecimientoOrigen'] = 'required';
            $rules['NroReferenciaOrigen'] = 'required';
            $rules['HoraEgreso'] = 'required';
            $rules['FechaReferencia'] = 'nullable|date';
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

            });
        }
    }
}
