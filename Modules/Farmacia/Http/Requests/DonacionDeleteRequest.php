<?php

namespace Modules\Farmacia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Farmacia\Rules\StockPuedeDispensarRule;

class DonacionDeleteRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'MovNumero'                     => 'nullable',
            'MovTipo'                       => 'nullable',
            'FechaCreacion'                 => 'nullable',
            'Estado'                        => 'nullable',
            'IdMotivoAnulacion'             => 'required',
            'IdAlmacen'                     => 'required',
            'IdCuentaAtencion'              => 'required',
            'CuentaInfo'                    => 'required',
            'IdTipoConcepto'                => 'required',
            'DocumentoIdTipo'               => 'required',
            'IdCoordinadorServicioSocial'   => 'required',
            'IdPrescriptorReceta'           => 'required',
            'IdDiagnostico'                 => 'required',
            'NroHistoriaClinica'            => 'required',
            'IdPaciente'                    => 'required',
            'Paciente'                      => 'required',
            'Observaciones'                 => 'nullable',
            'Detalles'                  => 'required|array|min:1',
            'Detalles.*.IdProducto'     =>  'required',
            'Detalles.*.Cantidad'       => 'required|numeric|gt:0',
            'Detalles.*.Precio'         => 'required|numeric',
            'Detalles.*.Total'          => 'required|numeric',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
        });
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
            $attr["Detalles.{$key}.Cantidad"] = "";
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
