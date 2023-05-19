<?php

namespace Modules\BancoSangre\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExamPreDonReq extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "solicitud_id"       => "required|numeric",
            "tomo_prueba_id"     => "nullable|numeric",
            "valido_prueba_id"   => "nullable|numeric",
            // "gruposanguineo_id"  => "required|numeric",
            "grupo_sanguineo"    => "nullable|string|max:3",
            "factor_rh"          => "nullable|string",
            "titulacion"         => "nullable|numeric",
            "score"              => "nullable|numeric",
            "hemoglobina"        => "nullable|numeric",
            "hematocrito"        => "nullable|numeric",
            "fenotipo_id"        => "nullable|numeric",
        ];
    }

    public function attributes()
    {
        return [
            'grupo_sanguineo' => 'Grupo Sanguineo',
            'factor_rh' => 'Factor RH',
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
}
