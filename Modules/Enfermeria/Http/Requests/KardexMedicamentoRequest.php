<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KardexMedicamentoRequest extends FormRequest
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
}
