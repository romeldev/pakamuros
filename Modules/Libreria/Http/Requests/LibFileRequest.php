<?php

namespace Modules\Libreria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LibFileRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $method = $this->method();
        return [
            'EtiquetasId' => 'required',
            'File' => $method === 'POST' ? 'required:file' : 'nullable',
            'FileName' => 'nullable|max:255',
            'Descripcion' => 'required|max:255',
        ];
    }

    public function attributes()
    {
        return [
            'EtiquetasId' => 'etiquetas',
            'File' => 'archivo',
            'FileName' => 'nombre del archivo',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $etiquetasId = $this->input('EtiquetasId');
            if (is_array($etiquetasId) && count($etiquetasId) === 0) {
                $validator->errors()->add('EtiquetasId', 'Debe seleccionar al menos una etiqueta.');
            }

            if (!is_array($etiquetasId) && strlen($etiquetasId) === 0) {
                $validator->errors()->add('EtiquetasId', 'Debe seleccionar al menos una etiqueta.');
            }
        });
    }
}
