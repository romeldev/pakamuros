<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\OrigenAtencion;
use Illuminate\Foundation\Http\FormRequest;

class CitaRequest extends FormRequest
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
            'IdProgramacion' => 'required|integer|exists:sigh.ProgramacionMedica,IdProgramacion',
            'IdEstadoCita' => 'required|integer|exists:sigh.TiposEstadosCita,IdEstadoCita',
            'IdTipoServicio' => 'required|integer|exists:sigh.TiposServicio,IdTipoServicio',
            'IdOrigenAtencion' => 'required|integer|exists:sigh.TiposOrigenAtencion,IdOrigenAtencion',
            'IdMedico' => 'required|integer|exists:sigh.Medicos,IdMedico',
            'IdServicio' => 'required|integer|exists:sigh.Servicios,IdServicio',
            'Fecha' => 'required|date:Y-m-d',
            'HoraInicio' => 'required|date_format:H:i',
            'HoraFin' => 'required|date_format:H:i',
            'Edad' => 'required|integer|gte:0',
            'Telefono' => 'required|digits:9',
            'IdTipoEdad' => 'required|integer|exists:sigh.TiposEdad,IdTipoEdad',
            'IdFuenteFinanciamiento' => 'required|integer|exists:sigh.FuentesFinanciamiento,IdFuenteFinanciamiento',
            'IdTipoFinanciamiento' => 'required|integer|exists:sigh.TiposFinanciamiento,IdTipoFinanciamiento',
            'IdPaciente' => 'required|integer|exists:sigh.Pacientes,IdPaciente',
        ];

        if($this->IdTipoFinanciamiento==TipoFinanciamiento::SIS) {
            $rules['IdSiaSis'] = 'required|integer';
        }

        if($this->IdOrigenAtencion && $origenAtencion = OrigenAtencion::find($this->IdOrigenAtencion)) {
            if( in_array($origenAtencion->Codigo, ['C', 'R']) ) {
                $rules['IdTipoReferenciaOrigen'] = 'required|integer|exists:sigh.TiposReferencia,IdTipoReferencia';
                $rules['NroReferenciaOrigen'] = 'required|digits:8';
                $rules['IdEstablecimientoOrigen'] = 'required|integer';
                $rules['FechaReferencia'] = 'required|date:Y-m-d';
            }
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
    public function prepareForValidation()
    {
        // Limpiar el campo 'Telefono' eliminando todo lo que no sean números
        $this->merge([
            'Telefono' => preg_replace('/\D/', '', $this->Telefono),
        ]);
    }
}
