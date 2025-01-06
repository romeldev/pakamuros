<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KardexIntervencionRequest extends FormRequest
{
    public function rules()
    {
        return [
            'IdTipo' => 'required|exists:EnfKardexTiposIntervenciones,IdTipoIntervencion',
            'IdProducto' => 'nullable',
            'IdFrecuencia' => 'required',
            'FrecuenciaPersonalizada' => 'nullable',
            'IdEmpleado' => 'nullable',
            'Observaciones' => 'nullable',
            'FechaRegistro' => 'nullable',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateTipo($validator);
            // $this->validateAdministraciones($validator);
        });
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
        // if ($tipo->RequiereResultado && !$this->input('Resultado')) {
        //     $validator->errors()->add('Resultado', 'El resultado es requerido');
        // }
        if ($tipo->RequiereFrecuencia) {
            if (!$this->input('IdFrecuencia')) {
                $validator->errors()->add('IdFrecuencia', 'La frecuencia es requerida');
            } else {
                if (($this->input('IdFrecuencia') == 1) && !$this->input('FrecuenciaPersonalizada')) {
                    $validator->errors()->add('FrecuenciaPersonalizada', 'La frecuencia personalizada es requerida');
                }
            }
        }
    }

    private function validateAdministraciones($validator)
    {
        //detalles
        $medicamentos = collect($this->input('Medicamentos'));
        //eliminados
        $kardex = $this->route('kardex');
        $medicamentoActuales = $kardex->medicamentos->pluck('IdMedicamento');
        $medicamentoEliminar = $medicamentoActuales->diff($medicamentos->pluck('IdMedicamento'));
        foreach ($medicamentoEliminar as $medicamento) {
            $kardexMed = $kardex->medicamentos->where('IdMedicamento', $medicamento)->first();
            if ($kardexMed->administraciones->count() > 0) {
                throw new \Exception("No se puede eliminar el medicamento {$kardexMed->Insumo->Nombre} porque tiene administraciones registradas");
            }
        }
    }
}
