<?php

namespace Modules\Susalud\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsultaSegurosRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        if($this->tiDocumento) {
            return [
                'nuDocumento' => 'required|digits_between:8,15',
            ];
        } else {
            return [
                'apPaternoPaciente' => 'required|string',
                'noPaciente' => 'required|string',
                'apMaternoPaciente' => 'sometimes|string',
            ];
        }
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
