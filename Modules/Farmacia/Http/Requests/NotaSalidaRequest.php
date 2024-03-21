<?php

namespace Modules\Farmacia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotaSalidaRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'MovNumero'                 => 'nullable',
            'MovTipo'                   => 'nullable',
            'FechaCreacion'             => 'nullable',
            'Estado'                    => 'nullable',
            'IdAlmacenOrigen'           => 'required',
            'IdAlmacenDestino'          => 'required',
            'IdTipoConcepto'            => 'required',
            'DocumentoIdTipo'           => 'required',
            'Observaciones'             => 'nullable',
            'DocumentoNumero'           => 'nullable',
            'IdMotivoAnulacion'         => 'nullable',
            'TipoPrecioNiNs'            => 'nullable',
            'DocumentoEsAutomatico'     => 'nullable',
            'Detalles'                  => 'required|array|min:1',
            'Detalles.*.Cantidad'       => 'required|numeric|gt:0',
            'Detalles.*.Precio'         => 'required|numeric|gt:0',
        ];
    }
}
