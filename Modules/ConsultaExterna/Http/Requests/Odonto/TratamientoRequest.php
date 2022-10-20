<?php
//create odonto request
namespace Modules\ConsultaExterna\Http\Requests\Odonto;

use Illuminate\Foundation\Http\FormRequest;

class TratamientoRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "edad" => "required",
            "tipo_edad_id" => "required|numeric",
            "peso" => "required|numeric",
            "talla" => "required|numeric",
            "temperatura" => "required|numeric",
            "presion_arterial" => "required",
            "evaluacion_id" => "required|numeric",
            "plan_tratamiento_id" => "nullable|numeric",
            "motivo_atencion" => "required",
            'diagnosticos' => 'required|array|min:1',
            'diagnosticos.*.clasificacion_id' => 'required',
            'tratamientos' => 'required|array|min:1',
            'tratamientos.*.diagnostico_id' => 'in_array:diagnosticos.*.diagnostico_id',
            "diagnotico_id" => "nullable",
            "especialista_id" => "nullable",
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
