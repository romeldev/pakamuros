<?php

namespace Modules\Interop\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InteropConfigPkcRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'pkc_client_id' => 'required',
            'pkc_client_secret' => 'required',
        ];

        if(isIp($this->pkcenter_host)) {
            $rules['pkc_host'] = 'required|ip';    
        }else {
            $rules['pkc_host'] = 'required|url';  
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
