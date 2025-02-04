<?php

namespace Modules\Farmacia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Farmacia\Rules\PreventaFarmDespachoRule;
use Modules\Farmacia\Rules\RecetaFarmDespachoRule;

class VentaDeleteRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $IsVentaD = $this->TipoVenta === 'D';
        $IsVentaN = $this->TipoVenta === 'N';
        $Despachado = $this->Despachado;
        $rules = [
            'DocumentoNumero'         => 'nullable',
            'DocumentoIdtipo'         => 'nullable',
            'EsPreventa'              => 'nullable',
            'Estado'                  => 'nullable',
            'FechaCreacion'           => 'nullable',
            'FuaCodigoPrestacion'     => 'nullable',
            'IdPreVenta'              => ['nullable', new PreventaFarmDespachoRule('R', $Despachado)],
            'IdPaquete'               => 'nullable',
            'IdReceta'                => ['nullable', new RecetaFarmDespachoRule('R')],
            'MovNumero'               => 'nullable',
            'MovTipo'                 => 'nullable',
            'TipoVenta'               => 'required',
            #P,D,N
            'IdTipoFinanciamiento'    => 'required',
            'IdFuenteFinanciamiento'  => 'nullable',
            'FuenteFinanciamiento'    => 'nullable',
            #D
            'IdPrescriptor'           => $IsVentaD ? 'required' : 'nullable',
            #P,D,N
            'IdTipoReceta'            => 'required',
            'IdDiagnostico'           => 'nullable',
            #D
            'IdCuenta'                => $IsVentaD ? 'required' : 'nullable',
            #D,N(TFINAN 6,10)
            'IdPaciente'              => $IsVentaD || ($IsVentaN && in_array($this->IdTipoFinanciamiento, [6, 10])) ? 'required' : 'nullable',
            'IdServicioPaciente'      => 'nullable',
            'AtencionText'            => 'nullable',
            'EstadoCuentaColor'       => 'nullable',
            'NroHistoriaClinica'      => $IsVentaD ? 'required' : 'nullable',
            'Paciente'                => $IsVentaD ? 'required' : 'nullable',
            'FechaHoraPrescribe'      => 'required|date|before_or_equal:now',
            'IAFANoCubre'             => 'required',
            'Despachado'              => 'required',
            'IdMotivoAnulacion'       => 'required',
            #P,D,N
            'IdAlmacen'               => 'required',
            'Detalles'                => 'required|array|min:1',
            'Detalles.*.Cantidad'       => 'required|numeric|gt:0',
            'Detalles.*.Precio'         => 'required|numeric|gt:0',
            'Detalles.*.Total'          => 'required|numeric|gt:0',
        ];

        return $rules;
    }

    public function attributes()
    {
        $attr = [
            "IdPaciente" => "paciente",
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

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateFUA($validator);
        });
    }

    public function validateFUA($validator)
    {
        if (isset($this->FuaCodigoPrestacion)) {
            $atencion = Atencion::where('IdCuentaAtencion', $this->IdCuenta)->first();
            if (isset($atencion->fua->IdEstado) && optional(($atencion)->fua->IdEstado != 1)) {
                $validator->errors()->add('FuaCodigoPrestacion', 'La FUA no se encuentra APERTURADA');
            }
        }
    }
}
