<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KardexSolucionRequest extends FormRequest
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
            'IdTipoSolucion' => 'required|integer',
            'IdKardex' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
            'Solucion' => 'required|string',
            'Abreviatura' => 'required|string',
            'IdViaAdministracion' => 'required|integer',
            'IdFrecuencia' => 'required|integer',
            'DosisUnitaria' => 'required|numeric',
            'UnidadMedida' => 'required|string',
            'DuracionTratamiento' => 'required|string',
            'Insumos' => 'required|array',
            'Insumos.*.IdInsumo' => 'required|integer',
            'Insumos.*.Cantidad' => 'required|numeric|gt:0',
            'Insumos.*.Unidad' => 'required|string',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $this->validateFrecuencia($validator);
            });
        }
    }

    private function validateFrecuencia($validator){
        $frecuencia = $this->input('IdFrecuencia');
        if($frecuencia == 1){
            $frecuenciaPersonalizada = $this->input('FrecuenciaPersonalizada');
            if(trim($frecuenciaPersonalizada) == ''){
                $validator->errors()->add('FrecuenciaPersonalizada', 'La frecuencia personalizada es requerida');
            }
        }
    }

    public function attributes()
    {
        $attrs = [];
        $insumos = $this->input('Insumos');
        foreach ($insumos as $key => $insumo) {
            $attrs["Insumos.$key.IdInsumo"] = 'insumo';
            $attrs["Insumos.$key.Cantidad"] = 'cantidad';
            $attrs["Insumos.$key.Unidad"] = 'unidad';
        }
        return $attrs;
    }

}
