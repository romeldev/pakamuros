<?php

namespace Modules\Emergencia\Http\Requests;

use App\Rules\MedicoPerteneceAlServicio;
use Illuminate\Foundation\Http\FormRequest;

class EvolucionStoreRequest extends FormRequest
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
        $rules = [
            'IdAtencion' => 'required|integer',
            'IdServicio' => 'required|integer',
            'SecuenciaEstancia' => 'required|integer',
            'IdMedico' => ['required', 'integer'],
            // 'IdMedico' => ['required', 'integer', new MedicoPerteneceAlServicio($this->IdServicio) ],
            'Fecha' => 'required|date',
        ];


        return $rules;
    }
}
