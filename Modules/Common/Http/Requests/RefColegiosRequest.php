<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RefColegiosRequest extends FormRequest
{
   
    /**
     * Determine if the user is authorized to make this request.
     *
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
        $id = ($model = $this->route('refcolegio')) ? $model->Codigo : 'NULL';
        // Esto regex:/^(0[1-9]|[1-9][0-9])$/ es para validar que el campo Codigo acepte valores como "01", "02", etc.
    
        return [
        'Descripcion' => [
            'required',
            'string',
            'min:5',
            'max:200',
            'unique:RefColegios,Descripcion,' . $id . ',Codigo'
        ],
        'Codigo' => [
            'required',
            'string',
            'regex:/^(0[1-9]|[1-9][0-9])$/',
            'max:2',
            'unique:RefColegios,Codigo,' . $id . ',Codigo'
        ],
    ];
    }

    public function messages()
    {
        return [
            'Codigo.regex' => 'El campo Código debe ser un número entre 01 y 99.',
        ];
    }
}
