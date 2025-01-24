<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Enfermeria\Models\Kardex;

class KardexMedicamentoRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'Medicamentos.*.IdMedicamento' => 'nullable|integer',
            'Medicamentos.*.DosisUnitaria' => 'required|numeric',
            'Medicamentos.*.DuracionTratamiento' => 'nullable',
            'Medicamentos.*.FrecuenciaPersonalizada' => 'nullable',
            'Medicamentos.*.IdFrecuencia' => 'required|integer',
            'Medicamentos.*.IdInsumo' => 'required|integer',
            'Medicamentos.*.IdViaAdministracion' => 'required|integer',
            'Medicamentos.*.UnidadMedida' => 'required|string',
        ];

        return $rules;
    }

    public function attributes()
    {
        return [
            'Medicamentos.*.IdMedicamento' => 'Id Medicamento',
            'Medicamentos.*.DosisUnitaria' => 'Dosis',
            'Medicamentos.*.DuracionTratamiento' => 'Duración',
            'Medicamentos.*.FrecuenciaPersonalizada' => 'Frecuencia',
            'Medicamentos.*.IdFrecuencia' => 'Frecuencia',
            'Medicamentos.*.IdInsumo' => 'Insumo',
            'Medicamentos.*.IdViaAdministracion' => 'Vía',
            'Medicamentos.*.UnidadMedida' => 'Unidad de Medida',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $this->validateFrecuencia($validator);
                $this->validateAdministraciones($validator);
            });
        }
    }

    private function validateFrecuencia($validator)
    {
        collect($this->input('Medicamentos'))->each(function ($medicamento, $key) use ($validator) {
            if ($medicamento['IdFrecuencia'] == 1 && empty($medicamento['FrecuenciaPersonalizada'])) {
                $validator->errors()->add("Medicamentos.{$key}.FrecuenciaPersonalizada", 'La frecuencia es requerida');
            }
        });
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
