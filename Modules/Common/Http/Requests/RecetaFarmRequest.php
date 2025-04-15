<?php

namespace Modules\Common\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Receta;
use Illuminate\Foundation\Http\FormRequest;

class RecetaFarmRequest extends FormRequest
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
            'IdEvolucion' => 'nullable|integer',
            'IdServicio' => 'required',
            'IdMedico' => 'required',
            'IdCuenta' => 'required',
            'IdPuntoCarga' => 'required',
            'Detalles' => 'required|array|min:1',
            // 'Detalles.*.TipoProducto' => 'required',
            // 'Detalles.*.IdItem' => 'required',
            // 'Detalles.*.IdDiagnostico' => 'required',
            // 'Detalles.*.Cantidad' => 'required|integer|gt:0',
            // 'Detalles.*.IdVia' => 'required|integer',
            // 'Detalles.*.IdDosis' => 'required|integer',
            // 'Detalles.*.IdFrecuencia' => 'required|integer',
            // 'Detalles.*.Observaciones' => 'required',
            // 'Detalles.*.IdEstadoDetalle' => 'required|integer',

            // // (new)
            // 'Detalles.*.DosisUnitaria' => 'required|numeric|gt:0',
            // 'Detalles.*.UnidadMedida' => 'required',
            // 'Detalles.*.DuracionTratamiento' => 'required',
        ];


        foreach($this->Detalles as $key => $detalle)
        {
            $id = $detalle['IdItem'];
            $tipoProducto = $detalle['TipoProducto'];

            $rules['Detalles.'.$key.'.TipoProducto'] = 'required';
            $rules['Detalles.'.$key.'.IdItem'] = 'required';
            if($this->IdTipoRecetaAtencion != Receta::RECETA_DOSIS_UNITARIA){
                $rules['Detalles.'.$key.'.Cantidad'] = 'required|integer|gt:0';
            }
            
            $rules['Detalles.'.$key.'.IdDiagnostico'] = 'required';

            if($this->IdTipoRecetaAtencion != Receta::RECETA_RAPIDA){
                
                $rules['Detalles.'.$key.'.IdFrecuencia'] = 'required|integer';
                // $rules['Detalles.'.$key.'.IdDosis'] = 'required|integer';
                // $rules['Detalles.'.$key.'.Observaciones'] = 'required';
                $rules['Detalles.'.$key.'.IdEstadoDetalle'] = 'required|integer';

                if($tipoProducto==0) { //medicamento
                    $rules['Detalles.'.$key.'.IdVia'] = 'required|integer';
                    $rules['Detalles.'.$key.'.DosisUnitaria'] = 'required|numeric|gt:0';
                    $rules['Detalles.'.$key.'.UnidadMedida'] = 'required';
                    // $rules['Detalles.'.$key.'.DuracionTratamiento'] = 'required';
                }else if($tipoProducto==1){ // insumo

                }
            }
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $this->validarAlta($validator);
            });
        }
    }

    public function validarAlta($validator){
        if($this->IdCuenta){
            $atencion = Atencion::where('IdCuentaAtencion', $this->IdCuenta)->first();
            if(!optional($atencion)->FechaEgreso) $validator->errors()->add('message', 'El Paciente tiene alta');
        }

    }
}
