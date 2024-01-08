<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FuenteFinanciamientoRequest extends FormRequest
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
        $id  = ($model = $this->route('fuenteFinanciamiento'))? $model->IdFuenteFinanciamiento: 'NULL';
        $rules = [
           'IdFuenteFinanciamiento' => 'required|numeric|unique:sigh.FuentesFinanciamiento,IdFuenteFinanciamiento,' . $id.',IdFuenteFinanciamiento',
           'Descripcion'            => 'required',
           'idTipoFinanciador'      => 'required',
           'codigo'                 => 'required',
           'idTipoConceptoFarmacia' => 'required',
           'UtilizadoEn'            => 'required',
           'tarifas'                => 'required|array|min:1',         
        ];
        return $rules;
    }

    
}
