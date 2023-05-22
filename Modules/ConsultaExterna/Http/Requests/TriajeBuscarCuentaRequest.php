<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TriajeBuscarCuentaRequest extends FormRequest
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
            'IdCuenta' => [
                'required',
                'integer',
                'exists:sigh.Atenciones,IdCuentaAtencion,IdTipoServicio,'.TipoServicio::CONSULTORIOS_EXTERNA
            ],
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

            });
        }
    }
}
