<?php

namespace Modules\OAuth\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShowLogoutFormRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'client_id' => 'nullable|uuid|exists:oauth_clients,id',
            'redirect_uri' => 'required_with:client_id',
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
}
