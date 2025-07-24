<?php

namespace Modules\Susalud\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Susalud\Services\Siteds\IdentificaEntidadService;

class IafasConvenioRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'status' => "required|boolean",
        ];

        return $rules;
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
