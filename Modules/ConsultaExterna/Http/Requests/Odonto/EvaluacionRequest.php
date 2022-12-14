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
            'cuenta_atencion_id' => 'required|numeric',
            'paciente_id' => 'required',
            'edad_text' => 'required',
            'telefono' => 'required|numeric',
            'etapa_vida_id' => 'required',
            'fecha_estimada_parto' => $req_gestante,
            'cpn' => $req_gestante,
            'edad_gestacional' => $req_gestante,
            'especialista_id' => 'required',
            'diagnosticos' => 'required|array|min:1',
            'diagnosticos.*.clasificacion_id' => 'required',
            'factCatTratamientos' => 'required|array|min:1',
            'factCatTratamientos.*.diagnostico_id' => 'in_array:diagnosticos.*.diagnostico_id',
            'riesgo_caries_ini.cons_azucar_id' => 'required',
            'riesgo_caries_ini.estado_higiene_id' => 'required',
            'riesgo_caries_ini.exp_caries_id' => 'required',
            'riesgo_caries_ini.iho_s' => 'required',
            'riesgo_caries_ini.indice_pb' => 'required',
            'riesgo_caries_ini.indice_pc' => 'required',
            'riesgo_caries_ini.nivel_riesgo_id' => 'required',
            'riesgo_caries_ini.indice_hig_oral.*.resultado' => 'required|numeric|between:0,3',
            'riesgo_caries_fin.cons_azucar_id' => 'nullable|numeric',
            'riesgo_caries_fin.estado_higiene_id' => 'nullable|numeric',
            'riesgo_caries_fin.exp_caries_id' => 'nullable|numeric',
            'riesgo_caries_fin.iho_s' => 'nullable|numeric',
            'riesgo_caries_fin.indice_pb' => 'nullable|numeric',
            'riesgo_caries_fin.indice_pc' => 'nullable|numeric',
            'riesgo_caries_fin.nivel_riesgo_id' => 'nullable  |numeric',
            'riesgo_caries_fin.indice_hig_oral.*.resultado' => 'nullable|numeric|between:0,3',
        ];
    }

    public function attributes()
    {
        $attr =  [
            'cuenta_atencion_id' => 'N° Cuenta',
            'paciente_hc' => 'Historia Clínica',
            'etapa_vida_id' => 'Etapa de vida',
            'fecha_estimada_parto' => 'Fecha estimada de parto',
            'cpn' => 'CPN',
            'edad_gestacional' => 'Edad gestacional',
            'especialista_id' => 'Especialista',
            'riesgo_caries_ini' => 'Riesgo de caries inicial',
            'factCatTratamientos' => 'Tratamientos',
            'riesgo_caries_ini.cons_azucar_id' => 'cons. azúcar',
            'riesgo_caries_ini.estado_higiene_id' => 'estado higiene',
            'riesgo_caries_ini.exp_caries_id' => 'exp. caries',
            'riesgo_caries_ini.iho_s' => 'IHO-S',
            'riesgo_caries_ini.indice_pb' => 'ind. PB',
            'riesgo_caries_ini.indice_pc' => 'ind. PC',
            'riesgo_caries_ini.nivel_riesgo_id' => 'riesgo caries',
            'riesgo_caries_fin.cons_azucar_id' => 'cons. azúcar',
            'riesgo_caries_fin.estado_higiene_id' => 'estado higiene',
            'riesgo_caries_fin.exp_caries_id' => 'exp. caries',
            'riesgo_caries_fin.iho_s' => 'IHO-S',
            'riesgo_caries_fin.indice_pb' => 'ind. PB',
            'riesgo_caries_fin.indice_pc' => 'ind. PC',
            'riesgo_caries_fin.nivel_riesgo_id' => 'riesgo caries',
        ];
        for ($i = 0; $i <= 11; $i++) {
            $attr['riesgo_caries_ini.indice_hig_oral.' . $i . '.resultado'] = '';
            $attr['riesgo_caries_fin.indice_hig_oral.' . $i . '.resultado'] = '';
        }
        return $attr;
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
