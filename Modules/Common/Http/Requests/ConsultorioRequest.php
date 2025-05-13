<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsultorioRequest extends FormRequest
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
        $id = ($model = $this->route('consultorio'))? $model->IdConsultorio: 'NULL';

        $rules = [
            'IdServicio' => 'required',
            'Nombre' => "required|unique:sigh.VConsultorios,Nombre,$id,IdConsultorio",
            'Codigo' => "required|max:6|unique:sigh.VConsultorios,Codigo,$id,IdConsultorio",

            'GeneraFua' => 'nullable|boolean',
            'Activo' => 'nullable|boolean',
            // 'IdProducto' => 'required',
            'EsPuntoCarga' => 'nullable|boolean',

            'IdTipoSexo' => 'nullable|integer',
            'IdTipoEdad' => 'nullable|integer',

            'GeneraFuaEnCita' => 'nullable|boolean',
            'CostoCeroCe' => 'nullable|boolean',
            'RequiereTriaje' => 'nullable|boolean',
            'UsaModuloNinoSano' => 'nullable|boolean',
            'UsaModuloMaterno' => 'nullable|boolean',

            'EsTriajeEmer' => 'nullable|boolean',
            'EsTopicoEmer' => 'nullable|boolean',
            'EsObservacionEmer' => 'nullable|boolean',

            'CodigoRenaes' => 'required|max:6',
            'TiempoPromedioAtencion' => 'required|integer|gte:5',
            'CondicionMaterna' => 'CondicionMaterna|boolean',
            'UsaModuloOdontologico' => 'UsaModuloOdontologico|integer',
            'RegistraCondicionMaterna' => 'nullable|boolean',
            'UsaModuloOdontologico' => 'nullable|boolean',
            'Farmacias' => 'nullable|array',
            'TopicoAmbulatorio' => 'required|boolean',
            
            'GeneraOrdenTerapia' => 'nullable|boolean',
            'VigenciaReceta' => 'nullable|integer'
        ];

        if($this->IdTipoEdad) {
            $rules['EdadMinima'] = 'required';
            $rules['EdadMaxima'] = 'required';
        }

        return $rules;
    }
}
