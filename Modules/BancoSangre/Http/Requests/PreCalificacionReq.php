<?php

namespace Modules\BancoSangre\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PreCalificacionReq extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id'                    => 'nullable',
            'SolicitudId'           => 'required',
            'PrecalificacionId'     => 'required',
            'Tiempo'                => 'nullable',
            'PermanenciaId'         => 'nullable',
            'FechaHabilitacion'     => 'nullable',
            'Motivo'                => 'nullable',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $precalificacionId = $this->PrecalificacionId;
            if ($precalificacionId == 3) {
                if (!$this->Tiempo) {
                    $validator->errors()->add('Tiempo', 'El campo Tiempo es requerido');
                }
                if (!$this->PermanenciaId) {
                    $validator->errors()->add('PermanenciaId', 'El campo PermanenciaId es requerido');
                }
                if (!$this->FechaHabilitacion) {
                    $validator->errors()->add('FechaHabilitacion', 'El campo FechaHabilitacion es requerido');
                }
                if (!$this->Motivo) {
                    $validator->errors()->add('Motivo', 'El campo Motivo es requerido');
                }
            }
            if ($precalificacionId == 4 && !$this->Motivo) {
                $validator->errors()->add('Motivo', 'El campo Motivo es requerido');
            }
        });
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
}
