<?php

namespace Modules\CentroQuirurgico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\CentroQuirurgico\Models\TipoRecuentoGasa;

class ReporteCirujanoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'IdProgramacion' => 'required',
            'IdTipoRecuentoGasa' => 'nullable',

            // 'HallazgosQuirurgicos' => 'required',
            // 'ProcedimientoQuirurgico' => 'required',
            // 'IdTipoRecuentoGasa' => 'required',
            // 'TieneMuestraQuirurgica' => 'required',
            // 'Observaciones' => 'nullable',

            // 'Diagnosticos' => 'required|array|min:1',
            // 'Diagnosticos.*.IdDiagnostico' => 'required',

            // 'Procedimientos' => 'required|array|min:1',
            // 'Procedimientos.*.IdProducto' => 'required',
            // 'Procedimientos.*.IdDiagnostico' => 'required',
            // 'Procedimientos.*.Tipo' => 'required',

            // 'Drenajes' => 'required|array|min:0',
            // 'Drenajes.*.IdTipoDrenaje' => 'required',
            // 'Drenajes.*.Cantidad' => 'required|integer|min:1',
        ];

        // if($this->IdTipoRecuentoGasa == TipoRecuentoGasa::INCOMPLETO){
        //     $rules['RecuentoGasasObservacion'] = 'required';
        // }

        return $rules;
    }
}
