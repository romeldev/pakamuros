<?php

namespace Modules\Procedimiento\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrdenProcedimientoRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        $rules = [
            'IdAtencion' => 'required|integer',
            'IdTipoServicio' => 'required|integer',
            'IdServicioSolicita' => 'required|integer',
            'IdMedicoSolicita' => 'required|integer',
            'IdFuenteFinanciamiento' => 'required|integer',
            'NroDocumento' => 'required',
            'ApellidoPaterno' => 'required',
            'ApellidoMaterno' => 'required',
            'Nombres' => 'required',
            'IdReceta' => 'required|integer',
            'IdEvolucion' => 'required|integer',
            'IdServicioAtiende' => 'required|integer',
            'IdMedicoAtiende' => 'required|integer',

            'Diagnosticos' => 'required|array',
            'Diagnosticos.*.IdDiagnostico' => 'required',
            'Diagnosticos.*.IdClasificacionDx' => 'required',
            'Diagnosticos.*.IdSubClasificacionDx' => 'required',

            'Procedimientos' => 'required|array',
            'Procedimientos.*.IdProducto' => 'required',
            'Procedimientos.*.IdDiagnostico' => 'required',
            'Procedimientos.*.CantidadSolicitada' => 'required',

        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

            });
        }
    }
}
