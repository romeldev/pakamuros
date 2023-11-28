<?php

namespace Modules\Farmacia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VentaRequest extends FormRequest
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
            'FechaHoraPrescribe'      => 'required',
            'IAFANoCubre'             => 'required',
            'IdAlmacen'         => 'required',
            'Detalles'                => 'required'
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
        return [
            // 'FuaCodigoPrestacion'     => 'FuaCodigoPrestacion',
        ];
    }

    public function messages()
    {
        return [
            'FuaCodigoPrestacion.required' => 'No tiene FuaCodigoPrestacion',
        ];
    }
}
