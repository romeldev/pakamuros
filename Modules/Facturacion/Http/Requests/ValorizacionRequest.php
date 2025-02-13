<?php

namespace Modules\Facturacion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Facturacion\Models\Valorizacion;

class ValorizacionRequest extends FormRequest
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
            'FechaRegistro' => 'required|date',
            'TipoRecurso' => 'required|string',
            
            'Detalles' => 'required|array|min:1',
            'Detalles.*.Fecha' => 'required|date',
            'Detalles.*.TipoProducto' => 'required|in:B,S',
            'Detalles.*.IdFinanciamiento' => 'required|integer',
            'Detalles.*.IdProducto' => 'required|integer',
            'Detalles.*.Precio' => 'required|numeric|gt:0',
            'Detalles.*.CantidadSolicitada' => 'required|numeric|gte:0',
            'Detalles.*.CantidadDespachada' => 'required|numeric|gte:0',
            // 'Detalles.*.Total' => 'required|date',
            'Detalles.*.IdDiagnostico' => 'nullable|integer',
            'Detalles.*.EsManual' => 'nullable|boolean',
            'Detalles.*.Excluir' => 'nullable|boolean',
            'Detalles.*.Observacion' => 'nullable|string',
            'Detalles.*.Descripcion' => 'required|string',
        ];

        if($this->TipoRecurso == Valorizacion::TIPO_RECURSO_MANUAL) {
            $rules['Nombre'] = 'required|string';
        }else {
            $rules['CodigoRecurso'] = 'required';
            $rules['IdRecurso'] = 'required';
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
