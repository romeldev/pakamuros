<?php

namespace Modules\Farmacia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Farmacia\Rules\RecetaFarmDespachoRule;
use Modules\Farmacia\Rules\StockPuedeDispensarRule;

class IntervSanitariaStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        // $param220 = $this->Parametros->where('IdParametro', 220)->first()->ValorTexto; //FDIASVTA
        // $param347 = $this->Parametros->where('IdParametro', 347)->first()->ValorTexto; //VTAS.INTSAN
        return [
            'DocumentoNumero'           => 'nullable',
            'DocumentoIdTipo'           => 'nullable',
            'FechaCreacion'             => 'nullable',
            'Estado'                    => 'nullable',
            'IdAlmacen'                 => 'required',
            'MovNumero'                 => 'nullable',
            'MovTipo'                   => 'nullable',
            'IdCoordinador'             =>  'required',
            'IdPrescriptor'             =>  'required',
            'IdDiagnostico'             =>  'required',
            'Diagnostico'               =>  'nullable',
            'NroHistoriaClinica'        =>  'required',
            'IdPaciente'                =>  'required',
            'IdComponente'              =>  'required',
            'IdSubComponente'           =>  'required',
            'FechaHoraPrescribe'        =>  'required|date|before_or_equal:now',
            'Observaciones'             =>  'nullable',
            'Detalles'                  =>  'required|array|min:1',
            'Detalles.*.IdProducto'     =>  'required',
            'Detalles.*.Cantidad'       =>  'required|numeric|gt:0',
            'Detalles.*.Precio'         => 'required|numeric',
            'Detalles.*.Total'          => 'required|numeric',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateDetallesCantidad($validator);
        });
    }

    public function validateDetallesCantidad($validator){
        $param220 = $this->Parametros->where('IdParametro', 220)->first()->ValorTexto; //FDIASVTAs
        foreach ($this->Detalles as $key => $detalle) {
            $saldos = $detalle['DBSaldos']->where('idProducto', $detalle['IdProducto']);
            $rule = new StockPuedeDispensarRule($detalle['IdProducto'], $this->IdAlmacen, $saldos, $param220);
            $rule->passes("Detalles.{$key}.Cantidad", $detalle['Cantidad']);
            if ($rule->message()) {
                $validator->errors()->add("Detalles.{$key}.Cantidad", $rule->message());
            }
        }
    }

    public function attributes()
    {
        $attr = [
            "IdPaciente" => "paciente",
            "IdTipoFinanciamiento" => "Tipo Financiamiento",
            "IdAlmacen" => "Almacen",
            "IdProducto" => "Producto",
            "IdCuenta" => "Cuenta",
            "IdTipoReceta" => "Tipo Receta",
        ];
        foreach ($this->Detalles as $key => $detalle) {
            $attr["Detalles.{$key}.IdTipoSalidaBienInsumo"] = 'Tipo Salida';
            $attr["Detalles.{$key}.IdProducto"] = "Producto";
            $attr["Detalles.{$key}.Cantidad"] = 'Cantidad';
            $attr["Detalles.{$key}.Precio"] = 'Precio';
            $attr["Detalles.{$key}.Total"] = 'Total';
        }
        return $attr;
    }

    public function messages()
    {
        return [
            'FuaCodigoPrestacion.required' => 'No tiene FuaCodigoPrestacion',
            'FechaHoraPrescribe.before_or_equal' => 'La fecha de prescripción no puede ser mayor a la fecha actual',
        ];
    }
}
