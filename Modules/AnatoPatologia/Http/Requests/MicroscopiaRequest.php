<?php

namespace Modules\AnatoPatologia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MicroscopiaRequest extends FormRequest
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
        // $informe = ($model = $this->route('microscopia'))? $model->IdInforme: 'NULL';

        $rules = [
            // 'IdTipoSolicitud' => 'required|integer',
            'FechaRecepcion' => 'nullable|string',
            'EstadoPro' => 'nullable|integer',
            'IdUsuario' => 'nullable|integer',
        ];

        // Reglas condicionales según el tipo de informe
        $tipoSolicitud = $this->input('IdTipoSolicitud');

        if ($tipoSolicitud == 3) {
            // Reglas para DetalleCervical
            $rules['detallesCervico.IdAnatoMetodoEvaluacion'] = 'integer|required';
            $rules['detallesCervico.IdAnatoOrigenMuestra'] = 'required|integer';
            $rules['detallesCervico.CalidadMuestra'] = 'required|boolean';
            $rules['detallesCervico.MotivoSatis'] = 'required_if:detallesCervico.CalidadMuestra,0|string|min:10|max:255|nullable';
            $rules['detallesCervico.ComponenteEndo'] = 'required_if:detallesCervico.CalidadMuestra,1|boolean|nullable';

            $rules['detallesCervico.IdAnatoAnormalidades'] = 'required_if:detallesCervico.CalidadMuestra,1|integer|nullable';
            $rules['detallesCervico.OtrosHallazgos'] = 'required_if:detallesCervico.IdAnatoAnormalidades,13|string|min:10|max:255|nullable';
            
            $rules['detallesCervico.Negativo'] = 'required_if:detallesCervico.CalidadMuestra,1|boolean|nullable';
            // ✅ Validación para detalleOrganismos (relación hasMany)
            $rules['detallesCervico.IdAnatoOrganismos'] = 'required_if:detallesCervico.CalidadMuestra,1|array|nullable|min:1'; // Debe ser un array y requerido

            // ✅ Validación para detallesCambiosCel (relación hasMany)
            $rules['detallesCervico.IdAnatoCambiosCelulares'] = 'required_if:detallesCervico.CalidadMuestra,1|array|nullable|min:1';
        }

        if (in_array($tipoSolicitud, [1, 2, 4, 5, 6])) {
            // Reglas para DetalleCitologia
            $rules['detallesMicro.Diagnosticos'] = 'min:1|required|array';

            $rules['detallesMicro.Descripcion'] = 'required|string|min:10|max:3000';
        }

        return $rules;
    }

}
