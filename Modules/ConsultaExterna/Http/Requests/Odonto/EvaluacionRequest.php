<?php
//create odonto request
namespace Modules\ConsultaExterna\Http\Requests\Odonto;

use Illuminate\Foundation\Http\FormRequest;

class EvaluacionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $is_store = $this->method() == 'POST';
        $is_gestante = $this->request->get('etapa_vida_id') == 5;
        $req_gestante = $is_gestante ? 'required' : 'nullable';
        return [
            'atencion_id' => 'required|numeric',
            'paciente_id' => 'required',
            'edad_text' => 'required',
            'telefono' => 'required|numeric',
            'etapa_vida_id' => 'required',
            'fecha_estimada_parto' => $req_gestante,
            'cpn' => $req_gestante,
            'edad_gestacional' => $req_gestante,
            'especialista_id' => 'required',
            'riesgo_caries_ini' => 'required|array',
        ];
    }

    public function attributes()
    {
        return [
            'atencion_id' => 'N° Cuenta',
            'paciente_hc' => 'Historia Clínica',
            'etapa_vida_id' => 'Etapa de vida',
            'fecha_estimada_parto' => 'Fecha estimada de parto',
            'cpn' => 'CPN',
            'edad_gestacional' => 'Edad gestacional',
            'especialista_id' => 'Especialista',
            'riesgo_caries_ini' => 'Riesgo de caries inicial',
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
