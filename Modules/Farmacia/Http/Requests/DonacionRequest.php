<?php

namespace Modules\Farmacia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\MovSalida;

class DonacionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'MovNumero'                     => 'nullable',
            'MovTipo'                       => 'nullable',
            'FechaCreacion'                 => 'nullable',
            'Estado'                        => 'nullable',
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
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateCuenta($validator);
        });
    }

    public function validateCuenta($validator)
    {
        if (!isset($this->IdCuentaAtencion)) {
            $validator->errors()->add('IdCuentaAtencion', 'La Cuenta es requerida');
        }
        if (!isset($this->NroHistoriaClinica)) {
            $validator->errors()->add('NroHistoriaClinica', 'El N° de Archivo es requerido');
        }
        if (!isset($this->IdPaciente)) {
            $validator->errors()->add('IdPaciente', 'El paciente es requerido');
        }
        $cuenta = Atencion::where('IdCuentaAtencion', $this->IdCuentaAtencion)->first();
        if (!$cuenta) {
            $validator->errors()->add('IdCuentaAtencion', 'La Cuenta no existe');
        }
        if ($cuenta->InfoText != $this->CuentaInfo) {
            $validator->errors()->add('CuentaInfo', 'N° Cuenta alterado despues de seleccionar la cuenta');
        }
        if ($cuenta->IdPaciente != $this->IdPaciente) {
            $validator->errors()->add('IdPaciente', 'El paciente no coincide con la cuenta');
        }
    }
}
