<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InterconsultaDiagnosticoRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'IdInterconsulta' => 'required|exists:interconsulta_diagnosticos,IdInterconsulta',
            'IdDiagnostico' => 'required|exists:sigh.Diagnosticos,IdDiagnostico',
            'IdSubclasificacionDx' => 'required|exists:sigh.SubclasificacionDiagnosticos,IdSubclasificacionDx',
            'Tipo' => 'required|in:1,2',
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
