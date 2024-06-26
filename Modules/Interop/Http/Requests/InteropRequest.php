<?php

namespace Modules\Interop\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InteropRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'client_id' => 'required',
            'client_secret' => 'required',
            'active' => 'nullable|boolean',
        ];

        if(isIp($this->pkcenter_host)) {
            $rules['pkcenter_host'] = 'required|ip';    
        }else {
            $rules['pkcenter_host'] = 'required|url';  
        }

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
