<?php

namespace Modules\Caja\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotaCreditoRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        dd($this->all());
        return [
            'caja_id' => 'required',
            'turno_id' => 'required',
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

    public function attributes()
    {
        return [
            'caja_id' => 'Caja',
            'turno_id' => 'Turno',
        ];
    }
}
