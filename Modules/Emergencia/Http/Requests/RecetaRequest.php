<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecetaRequest extends FormRequest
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
            'IdServicio' => 'required',
            'IdMedico' => 'required',
            'IdCuenta' => 'required',
            'IdPunto' => 'required',
            'detalles' => 'required|array|min:1',
        ];

        if($this->IdPunto==5){
            $rules["detalles.*.IdProducto"] = [ 'required' ];
            $rules["detalles.*.IdDiagnostico"] = [ 'required' ];
            $rules["detalles.*.Cantidad"] = [ 'required', 'integer', 'gt:0' ];
            $rules["detalles.*.IdDosis"] = [ 'required'];
            $rules["detalles.*.IdVia"] = [ 'required'];
        } else if($this->IdPunto==0) {// Otros CPT
            $rules["detalles.*.IdProducto"] = [ 'required' ];
            $rules["detalles.*.Cantidad"] = [ 'required', 'integer', 'gt:0' ];
        }else{
            $rules["detalles.*.IdProducto"] = [ 'required' ];
            $rules["detalles.*.IdDiagnostico"] = [ 'required' ];
            $rules["detalles.*.Cantidad"] = [ 'required', 'integer', 'gt:0' ];
        }

        return $rules;
    }
}
