<?php

namespace Modules\Farmacia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Farmacia\Rules\StockSuficienteRule;

class VentaStoreRequest extends FormRequest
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
        $rules = [
            'DocumentoNumero'         => 'nullable',
            'DocumentoIdtipo'         => 'nullable',
            'EsPreventa'              => 'nullable',
            'Estado'                  => 'nullable',
            'FechaCreacion'           => 'nullable',
            'FuaCodigoPrestacion'     => 'nullable',
            'IdPreVenta'              => 'nullable',
            'IdPaquete'               => 'nullable',
            'IdReceta'                => 'nullable',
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
            'IdServicioPaciente'      => $IsVentaD ? 'required' : 'nullable',
            'AtencionText'            => $IsVentaD ? 'required' : 'nullable',
            'EstadoCuentaColor'       => $IsVentaD ? 'required' : 'nullable',
            'NroHistoriaClinica'      => $IsVentaD ? 'required' : 'nullable',
            'Paciente'                => $IsVentaD ? 'required' : 'nullable',
            'FechaHoraPrescribe'      => 'required|date|before_or_equal:now',
            'IAFANoCubre'             => 'required',
            #P,D,N
            'IdAlmacen'               => 'required',
            'Detalles'                => 'required|array|min:1',
            // 'Detalles.*.Cantidad'     => ['gt:0', 'required', 'numeric', new StockSuficienteRule($this->Detalles, $this->IdAlmacen)],
        ];

        foreach ($this->Detalles as $key => $detalle) {
            $rules["Detalles.{$key}.IdProducto"] = 'required';
            $rules["Detalles.{$key}.PrecioUnitario"] = 'required';
            $rules["Detalles.{$key}.PrecioTotal"] = 'required';
            $rules["Detalles.{$key}.Cantidad"] = ['gt:0', 'required', 'numeric', new StockSuficienteRule($detalle['IdProducto'], $this->IdAlmacen)];
        }

        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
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
}
