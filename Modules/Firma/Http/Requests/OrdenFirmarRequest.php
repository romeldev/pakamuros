<?php

namespace Modules\Firma\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class OrdenFirmarRequest extends FormRequest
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
            'user_id' => 'required|integer',
            'docs' => 'required|array|min:1',
            'config' => 'required|array',
            'config.firmamasiva' => 'required|boolean',
            // 'config.modo' => 'required',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $this->validateDocsWithMasiva();
                
            });
        }
    }

    public function validateDocsWithMasiva()
    {
        $masiva = $this->config['firmamasiva']?? false;
        $docs = $this->docs;

        if($masiva===false && count($docs)>1) {
            $this->validator->errors()->add('docs', 'No se puede firmar mas de un documento en modo simple');
        }
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => 'La solicitud contiene errores de validación',
            'errors' => $validator->errors(),
        ], 422));
    }
}
