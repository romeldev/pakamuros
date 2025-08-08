<?php

namespace Modules\Farmacia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Foundation\Http\FormRequest;

class HojaDevolucionStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'IdEstadoDevolucion'        => 'required',
            'IdAlmacenOrigen'           => 'required',
            'IdAlmacenDestino'          => 'required',
            'FechaDevolucion'           => 'required',
            'IdCuenta'                  => 'required',
            'IdPaciente'                => 'nullable',
            'NroCama'                   => 'nullable',

            'Detalles'                  => 'required|array|min:1',
            'Detalles.*.IdProducto'     =>  'required',
            'Detalles.*.Cantidad'       => 'required|numeric|gt:0',
            'Detalles.*.IdMotivoDevolucion'       => 'required',
        ];
    }

    public function attributes()
    {
        $attr = [
            "IdEstadoDevolucion" => "Estado de Devolución",
            "IdAlmacenOrigen" => "Almacen Origen",
            "IdAlmacenDestino" => "Almacen Destino",
            "IdCuenta" => "Cuenta",
            "IdPaciente" => "Paciente",
            "NroCama" => "Número de Cama",
            "FechaDevolucion" => "Fecha de Devolución",
        ];
        foreach ($this->Detalles as $key => $detalle) {
            $attr["Detalles.{$key}.IdMotivoDevolucion"] = 'Motivo de Devolución';
            $attr["Detalles.{$key}.IdProducto"] = "Producto";
            $attr["Detalles.{$key}.Cantidad"] = 'Cantidad';
        }
        return $attr;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateCuenta($validator);
        });
    }

    public function validateCuenta($validator)
    {
        if (!isset($this->IdCuenta)) {
            $validator->errors()->add('IdCuenta', 'La Cuenta es requerida');
        }
        if (!isset($this->IdPaciente)) {
            $validator->errors()->add('IdPaciente', 'El paciente es requerido');
        }
        $cuenta = Atencion::where('IdCuentaAtencion', $this->IdCuenta)->first();
        if (!$cuenta) {
            $validator->errors()->add('IdCuenta', 'La Cuenta no existe');
        } else {
            // if ($cuenta->InfoText != $this->CuentaInfo) {
            //     $validator->errors()->add('CuentaInfo', 'N° Cuenta alterado despues de seleccionar la cuenta');
            // }
            // if ($cuenta->IdPaciente != $this->IdPaciente) {
            //     $validator->errors()->add('IdPaciente', 'El paciente no coincide con la cuenta');
            // }
        }
    }
}
