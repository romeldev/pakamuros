<?php

namespace Modules\Obstetricia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Obstetricia\Models\BalanceHidricoParametro;

class Egreso24Request extends FormRequest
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
            'IdAtencion' => 'required|integer',
            'IdEstancia' => 'required|integer',
            'FechaRegistro' => 'required|date',
            'Detalles' => 'required|array|min:1',
        ];

        if(is_array($this->Detalles) && count($this->Detalles) > 0) {
            $parametros = BalanceHidricoParametro::where('Tipo', BalanceHidricoParametro::EGRESO)->get();
            
            foreach ($this->Detalles as $key => $detalle) {

                

                if( in_array($detalle['Codigo'], ['OE01', 'OE02']) && trim($detalle['Valor'])!=='' ) {
                    $rules['Detalles.'.$key.'.Codigo'] = 'required|string';
                    $rules['Detalles.'.$key.'.Valor'] = 'nullable|numeric';
                    $rules['Detalles.'.$key.'.Descripcion'] = 'required|string';
                }else {
                    $rules['Detalles.'.$key.'.Codigo'] = 'required|string';
                    $rules['Detalles.'.$key.'.Valor'] = 'nullable|numeric';
                    $rules['Detalles.'.$key.'.Descripcion'] = 'nullable|string';
                }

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
}
