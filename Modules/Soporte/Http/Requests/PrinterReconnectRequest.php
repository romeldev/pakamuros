<?php

namespace Modules\Soporte\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrinterReconnectRequest extends FormRequest
{
    public function rules()
    {
        return [
            'hostname' => 'required',
            // 'user' => 'required',
            // 'password' => 'required',
        ];
    }
}
