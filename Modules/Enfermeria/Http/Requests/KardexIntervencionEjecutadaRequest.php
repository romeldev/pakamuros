<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KardexIntervencionEjecutadaRequest extends FormRequest
{
    public function rules()
    {
        return [
            'IdIntervencionEjecutada' => 'nullable|integer',
            'IdSeguimiento' => 'required|integer',
            'IdTipo' => 'required|exists:EnfKardexTiposIntervenciones,IdTipoIntervencion',
            'IdProducto' => 'nullable',
            'IdFrecuencia' => 'nullable',
            'FrecuenciaPersonalizada' => 'nullable',
            'IdEmpleado' => 'nullable',
            'IdTurno' => 'required|integer',
            'IdEstado' => 'required|integer',
            'Observaciones' => 'nullable',
            'FechaHoraRegistro' => 'nullable|date',
            'FechaHoraEjecucion' => 'required|date',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $this->validateTipo($validator);
            });
        }
    }
    private function validateTipo($validator)
    {
        $tipo = $this->input('IdTipo');
        $tipo = \Modules\Enfermeria\Models\KardexTipoIntervencion::find($tipo);
        if (!$tipo) {
            return $validator->errors()->add('IdTipo', 'El tipo de intervención no es válido');
        }
        if ($tipo->IdTipoIntervencion == 8 && !$this->input('IdProducto')) {
            $validator->errors()->add('IdProducto', 'El producto es requerido');
        }

        if ($tipo->RequiereFrecuencia) {
            if (!$this->input('IdFrecuencia')) {
                $validator->errors()->add('IdFrecuencia', 'La frecuencia es requerida');
            } else {
                if (($this->input('IdFrecuencia') == 1) && !$this->input('FrecuenciaPersonalizada')) {
                    $validator->errors()->add('FrecuenciaPersonalizada', 'La frecuencia personalizada es requerida');
                }
            }
        }

        if ($tipo->RequiereResultado && !$this->input('Valor')) {
            $validator->errors()->add('Valor', 'El valor es requerido');
        }
    }
}
