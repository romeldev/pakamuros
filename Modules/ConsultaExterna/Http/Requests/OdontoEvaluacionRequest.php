<?php

namespace Modules\ConsultaExterna\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OdontoEvaluacionRequest extends FormRequest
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
        return [
            'CuentaId' => 'required|integer',
            'Cariados' => 'required|integer',
            'Obturados' => 'required|integer',
            'Extraer' => 'required|integer',
            'Perdidos' => 'required|integer',
            'CPOD_CEOD' => 'required|integer',
            'OclusionId' => 'required|integer',
            'ExpCariesId' => 'required|integer',
            'ConsAzucarId' => 'required|integer',
            'EstadoHigieneId' => 'required|integer',
            'NivelRiesgoId' => 'required|integer',
            'IndiceHigieneOralSimple' => 'nullable|array',
            'IndiceHigieneOralSimple.*.resultado' => 'nullable|integer|between:0,3',
            'IndicePB' => 'nullable|integer',
            'IndicePC' => 'nullable|integer',
            'ihoS' => 'nullable|integer',
        ];
    }

    public function withValidator($validator)
    {
        if (!$validator->fails()) {
            $validator->after(function ($validator) {
            });
        }
    }

    public function attributes()
    {
        $attrs = [
            'CuentaId' => 'Cuenta',
            'ExpCariesId' => 'Experiencia de caries',
            'ConsAzucarId' => 'Consumo de azucar',
            'EstadoHigieneId' => 'Estado de higiene',
            'NivelRiesgoId' => 'Nivel de riesgo',
            'IndHigOralSimp' => 'Indice de higiene oral',
            'IndicePB' => 'Indice de placa bacteriana',
            'IndicePC' => 'Indice de placa comunitaria',
            'ihoS' => 'Indice de higiene oral simplificado',
        ];
        $detalles = $this->IndiceHigieneOralSimple;
        foreach ($detalles as $key => $detalle) {
            $attrs["IndiceHigieneOralSimple.$key.resultado"] = "IHO";
        }
        return $attrs;
    }
}
