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
        return [
            'DocumentoNumero'         => 'nullable',
            'DocumentoIdtipo'         => 'nullable',
            'EsPreventa'              => 'nullable',
            'Estado'                  => 'nullable',
            'FechaCreacion'           => 'nullable',
            'FuaCodigoPrestacion'     => 'nullable',
            'MovNumero'               => 'required',
            'MovTipo'                 => 'required',
            'TipoVenta'               => 'required',
            'IdPreVenta'              => 'required',
            'IdTipoFinanciamiento'    => 'required',
            'IdFuenteFinanciamiento'  => 'required',
            'FuenteFinanciamiento'    => 'required',
            'IdPrescriptor'           => 'required',
            'IdTipoReceta'            => 'required',
            'IdDiagnostico'           => 'required',
            'IdCuenta'                => 'required',
            'AtencionText'            => 'required',
            'EstadoCuentaColor'       => 'required',
            'IdServicioPaciente'      => 'required',
            'IdPaciente'              => 'required',
            'NroHistoriaClinica'      => 'required',
            'Paciente'                => 'required',
            'FechaHoraPrescribe'      => 'required',
            'IdPaquete'               => 'required',
            'IdReceta'                => 'required',
            'IAFANoCubre'             => 'required',
            'IdAlmacenOrigen'         => 'required',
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
