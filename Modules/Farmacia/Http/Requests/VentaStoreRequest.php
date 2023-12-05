<?php

namespace Modules\Farmacia\Http\Requests;

use App\Rules\StockSuficienteRule;
use Illuminate\Foundation\Http\FormRequest;

class VentaStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $IsVenta = $this->TipoVenta === 'D';
        return [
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
            'IdTipoFinanciamiento'    => 'required',
            'IdFuenteFinanciamiento'  => 'nullable',
            'FuenteFinanciamiento'    => 'nullable',
            'IdPrescriptor'           => 'required',
            'IdTipoReceta'            => 'required',
            'IdDiagnostico'           => 'nullable',
            'IdCuenta'                => $IsVenta ? 'required' : 'nullable',
            'IdPaciente'              => $IsVenta ? 'required' : 'nullable',
            'IdServicioPaciente'      => $IsVenta ? 'required' : 'nullable',
            'AtencionText'            => $IsVenta ? 'required' : 'nullable',
            'EstadoCuentaColor'       => $IsVenta ? 'required' : 'nullable',
            'NroHistoriaClinica'      => $IsVenta ? 'required' : 'nullable',
            'Paciente'                => $IsVenta ? 'required' : 'nullable',
            'FechaHoraPrescribe'      => 'required|date|before_or_equal:now',
            'IAFANoCubre'             => 'required',
            'IdAlmacen'               => 'required',
            'Detalles'                => 'required|array|min:1',
            'Detalles.*.Cantidad'     => ['gt:0', 'required', 'numeric', new StockSuficienteRule($this->Detalles, $this->IdAlmacen)],
        ];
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
        $attr = [];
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
