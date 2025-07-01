<?php

namespace Modules\AnatoPatologia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SolicitudesRequest extends FormRequest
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
        $solicitud = ($model = $this->route('solicitude'))? $model->IdSolicitud: 'NULL';

        $rules = [

            'IdServicioIngreso' => 'nullable|integer',
            'IdTipoSolicitud' => 'required|integer',
            'IdProcedimiento' => 'nullable|integer',
            'Correlativo' => 'nullable|string|unique:sigh.AnatoSolicitudes,Correlativo,'.$solicitud.',IdSolicitud',
            'IdBiopsiaPieza' => 'nullable|integer',
            'IdDiagnostico' => 'required|integer',
            'Cantidad' => 'required|integer|min:1|max:10',
            'CodigoMuestra' => 'required|string|unique:sigh.AnatoSolicitudes,CodigoMuestra,'.$solicitud.',IdSolicitud',
            'FechaRegistro' => 'nullable|string',
            'Estado' => 'required|integer',
            'IdUsuario' => 'nullable|integer',
            'IdEvolucion' => 'nullable|integer',
            'detalles' => 'required|array', // Los detalles deben ser un array
        ];

        // Reglas condicionales según el tipo de solicitud
        $tipoSolicitud = $this->input('IdTipoSolicitud');

        if ($tipoSolicitud == 3) {
            // Reglas para DetalleCervical
            $rules['detalles.UltimaRegla'] = 'required|date';
            $rules['detalles.Embarazada'] = 'required|boolean';
            $rules['detalles.UsaAnti'] = 'required|boolean';
            $rules['detalles.NombreAnti'] = 'required_if:detalles.UsaAnti,1|string|min:3|max:30|nullable';
            $rules['detalles.Sintomas'] = 'required|string|min:10|max:255';
            $rules['detalles.Colposcopia'] = 'required|boolean';
            $rules['detalles.FechaColposcopia'] = 'required_if:detalles.Colposcopia,1|date|nullable';
            $rules['detalles.ResulColposcopia'] = 'required_if:detalles.Colposcopia,1|boolean|nullable';
            $rules['detalles.Hallazgos'] = 'string|min:10|max:255|nullable';
        }

        if (in_array($tipoSolicitud, [4, 5])) {
            // Reglas para DetalleCitologia
            $rules['detalles.TiempoEnf'] = 'required|string|min:4|max:255';
            $rules['detalles.SintPrincipal'] = 'required|string|min:10|max:255';
            $rules['detalles.RelatoEnf'] = 'required|string|min:10|max:255';
            $rules['detalles.DatosMuestraCito'] = 'required|string|min:10|max:255';

            // Reglas para los exámenes de citología
            $rules['detalles.Examenes'] = 'min:1|required|array';
            $rules['detalles.Examenes.*.IdTipoExamen'] = 'nullable|integer';
            // |exists:sigh.AnatoTipoExamen,IdTipoExamen';
            $rules['detalles.Examenes.*.Descripcion'] = 'required|string|max:255';
            $rules['detalles.Examenes.*.Comentario'] = 'required|string|max:255';
        }

        if (in_array($tipoSolicitud, [1, 2, 6])) {
            // Reglas para DetalleBiopsia
            $rules['detalles.MotivoEstudio'] = 'required|string|min:10|max:255';
            $rules['detalles.DatosClinicos'] = 'required|string|min:10|max:255';
            $rules['detalles.DatosMuestra'] = 'required|string|min:10|max:255';

            // Reglas para los diagnósticos de biopsia
            // $rules['detalles.Diagnosticos'] = 'min:1|required|array';
            // $rules['detalles.Diagnosticos.*.IdDiagnostico'] = 'required|integer';
            // // |exists:sigh.AnatoDetalleDiagnostico,IdDiagnostico';
            // $rules['detalles.Diagnosticos.*.Descripcion'] = 'required|string|max:255';
            // $rules['detalles.Diagnosticos.*.Codigo'] = 'required|string|max:50';
            // $rules['detalles.Diagnosticos.*.Tipo'] = 'required|string|max:50';
        }

        return $rules;
    }
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $data = $this->input('detalles');

            // Validar que Hallazgos sea requerido si Colposcopia es 1 y ResulColposcopia es 0
            if (!empty($data['Colposcopia']) && $data['Colposcopia'] == 1 && isset($data['ResulColposcopia']) && $data['ResulColposcopia'] == 0) {
                if (empty($data['Hallazgos'])) {
                    $validator->errors()->add('detalles.Hallazgos', 'El campo Hallazgos es obligatorio');
                }
            }
        });
        $tipoSolicitud = $this->input('IdTipoSolicitud');
        $correlativo = $this->input('Correlativo');
        $idServicio = $this->input('IdServicioIngreso');

        $validator->after(function ($validator) use ($tipoSolicitud, $correlativo, $idServicio) {
            // Si hay Correlativo, IdProcedimiento es requerido
            if (!is_null($correlativo)) {
                if (is_null($this->input('IdProcedimiento'))) {
                    $validator->errors()->add('IdProcedimiento', 'Este campo es obligatorio cuando hay Correlativo.');
                }

                // Si además el tipo de solicitud es 1, IdBiopsiaPieza también es requerido
                if ((int)$tipoSolicitud === 1 && is_null($this->input('IdBiopsiaPieza'))) {
                    $validator->errors()->add('IdBiopsiaPieza', 'Este campo es obligatorio cuando hay Correlativo y el tipo de solicitud es 1.');
                }
            }
            // Si IdServicioIngreso es 324, IdUsuario es requerido
            if ((int)$idServicio === 324 && is_null($this->input('IdUsuario'))) {
                $validator->errors()->add('IdUsuario', 'Este campo es obligatorio para Anatomía Patológica');
            }
        });
    }
}
