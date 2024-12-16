<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Common\Models\Consultorio;

class CatalagoPaquetesRequest extends FormRequest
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

    public function rules()
    {
        $rules =  [
            'IdPuntoCarga' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
            //'IdServicio' => 'required|integer',
        ];
        if($this->IdServicio){
            $farmaciasConsultorio = Consultorio::find($this->IdServicio)->Farmacias;
            if($farmaciasConsultorio->isEmpty()) $rules['message'] = 'required';
        }
        
        return $rules;
    }

    public function messages()
    {
        return [
            'message.required' => "El consultorio no tiene farmacia asociada",
        ];
    }
}
