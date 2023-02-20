<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EvolucionRequest extends FormRequest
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
            'IdAtencion' => 'required',
            'SecuenciaEstancia' => 'required',
            'IdMedico' => 'required',
            'Fecha' => 'required|date',

            'Subjetivo' => 'required',
            // 'Objetivo' => 'required',
            'Apreciacion' => 'required',

            'EFGeneral' => 'required',
        ];

        //validar que almenos dos items del examen fisico esten llenos

        if($this->someOneEF()==0) {
            $rules['ExamenFisico'] = 'required';
        }

        return $rules;
    }

    public function someOneEF() {
        $items = collect([
            ['value' => trim($this['EFRespiratorio'])],
            ['value' => trim($this['EFCardiovascular'])],
            ['value' => trim($this['EFAbdomen'])],
            ['value' => trim($this['EFNeurologico'])],
            ['value' => trim($this['EFGenitourinario'])],
            ['value' => trim($this['EFLocomotor'])],
        ]);

        return $items->where('value', '!=', '')->count();
    }

    public function messages()
    {
        return [
            'ExamenFisico.required' => 'Debe ingresar al menos dos items del examen fisico.',
        ];
    }
}
