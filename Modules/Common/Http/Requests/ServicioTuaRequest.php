<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServicioTuaRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $id = ($model = $this->route('serviciostua')) ? $model->IdServicio : 'NULL';

        return [
            'Nombre' => 'required|string|min:5|max:100|unique:ServicioTua,Nombre,' . $id . ',IdServicio',
            'IdAgrupacionServicio' => 'required|integer',
            'Hora' => 'required|date_format:H:i',
        ];

    }

    public function messages()
    {
        // Puedes personalizar los mensajes de error aquí
        return [
            //'Nombre.required' => 'El campo Nombre es obligatorio.',
            'IdAgrupacionServicio.required' => 'El campo Agrupación de Servicio es obligatorio.',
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
