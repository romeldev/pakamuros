<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContenedorRequest extends FormRequest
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
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id_tipo_contenedor'        => 'required',
            'id_marca'                  => 'required',
            'capacidad'                 => 'required',
            'material'                  => 'required',
            'serie'                     => 'required',
            'n_epatrimonial'            => 'nullable',
            'id_tipo_propietario'       => 'required',
            'n_iden_propietario'        => 'required',
            'nom_propietario'           => 'required',
            'f_prueba'                  => 'nullable|date',
            'est_conservacion'          => 'required',
            'disponibilidad'            => 'required|gte:0|lte:capacidad',
            'id_servicio_origen'        => 'required',
            'es_origen'                 => 'required',
            'id_servicio_actual'        => 'required',
            'ubicacion_actual'          => 'nullable',
            'estado'                    => 'nullable',
            'motivo_baja'               => 'nullable',
            'usuario_baja'              => 'nullable',
            'fecha_baja'                => 'nullable',
            'observacion'               => 'nullable',
            'valvula'                   => 'required',
            'regulador'                 => 'required',
            'manometro'                 => 'required',
            'flujometro'                => 'required',
            'frasco_humidificador'      => 'required',
            'carro_portable'            => 'required',
        ];
    }

    public static function rulesStoreOtros()
    {
        return [
            'id_tipo_contenedor'        => 'required',
            'id_marca'                  => 'required',
            'capacidad'                 => 'required',
            'material'                  => 'required',
            'serie'                     => 'required',
            'n_epatrimonial'            => 'nullable',
            'id_tipo_propietario'       => 'required',
            'n_iden_propietario'        => 'required',
            'nom_propietario'           => 'required',
            'f_prueba'                  => 'nullable|date',
            'est_conservacion'          => 'required',
            'disponibilidad'            => 'required|gte:0|lte:capacidad',
            'id_servicio_origen'        => 'required',
            'es_origen'                 => 'required',
            'id_servicio_actual'        => 'required',
            'ubicacion_actual'          => 'nullable',
            'estado'                    => 'nullable',
            'motivo_baja'               => 'nullable',
            'usuario_baja'              => 'nullable',
            'fecha_baja'                => 'nullable',
            'observacion'               => 'nullable',
            'valvula'                   => 'required',
            'regulador'                 => 'required',
            'manometro'                 => 'required',
            'flujometro'                => 'required',
            'frasco_humidificador'      => 'required',
            'carro_portable'            => 'required',
        ];
    }

    public static function rulesStorePlantaProductora()
    {
        return [
            'id_tipo_contenedor'        => 'required',
            'id_marca'                  => 'required',
            'capacidad_produccion'      => 'required',
            'material'                  => 'required',
            'serie'                     => 'required',
            'n_epatrimonial'            => 'nullable',
            'id_tipo_propietario'       => 'required',
            'n_iden_propietario'        => 'required',
            'nom_propietario'           => 'required',
            'f_prueba'                  => 'nullable|date',
            'est_conservacion'          => 'required',
            'disponibilidad'            => 'required|gte:0|lte:capacidad_produccion',
            'id_servicio_origen'        => 'required',
            'es_origen'                 => 'required',
            'id_servicio_actual'        => 'required',
            'ubicacion_actual'          => 'nullable',
            'estado'                    => 'nullable',
            'motivo_baja'               => 'nullable',
            'usuario_baja'              => 'nullable',
            'fecha_baja'                => 'nullable',
            'observacion'               => 'nullable',
            'valvula'                   => 'required',
            'regulador'                 => 'required',
            'manometro'                 => 'required',
            'flujometro'                => 'required',
            'frasco_humidificador'      => 'required',
            'carro_portable'            => 'required',
        ];
    }

    public static function rulesUpdateOtros()
    {
        return [
            'id_marca'                  => 'required',
            'capacidad'                 => 'required',
            'material'                  => 'required',
            'serie'                     => 'required',
            'n_epatrimonial'            => 'nullable',
            'id_tipo_propietario'       => 'required',
            'n_iden_propietario'        => 'required',
            'nom_propietario'           => 'required',
            'f_prueba'                  => 'nullable|date',
            'est_conservacion'          => 'required',
        ];
    }

    public static function rulesUpdatePlantaProductora()
    {
        return [
            'id_marca'                  => 'required',
            'capacidad_produccion'      => 'required',
            'material'                  => 'required',
            'serie'                     => 'required',
            'n_epatrimonial'            => 'nullable',
            'id_tipo_propietario'       => 'required',
            'n_iden_propietario'        => 'required',
            'nom_propietario'           => 'required',
            'f_prueba'                  => 'nullable|date',
            'est_conservacion'          => 'required',
        ];
    }

    public static function rulesAjusteDisponibilidad()
    {
        return [
            'id_contenedor'             => 'required',
            'nueva_disponibilidad'      => 'required|numeric|gt:0',

        ];
    }

    public static function attributesContenedor()
    {
        return [
            'id_tipo_contenedor'        => 'tipo de contenedor',
            'id_marca'                  => 'marca',
            'capacidad'                 => 'capacidad',
            'capacidad_produccion'      => 'capacidad de producción',
            'material'                  => 'material',
            'serie'                     => 'serie',
            'n_epatrimonial'            => 'número de identificación patrimonial',
            'id_tipo_propietario'       => 'tipo de propietario',
            'n_iden_propietario'        => 'N° Propietario',
            'nom_propietario'           => 'nombre del propietario',
            'f_prueba'                  => 'fecha de prueba',
            'est_conservacion'          => 'estado de conservación',
            'disponibilidad'            => 'disponibilidad',
            'es_origen'                 => 'es origen',
            'id_servicio_origen'        => 'servicio de origen',
            'id_servicio_actual'        => 'servicio',
            'ubicacion_actual'          => 'ubicación',
            'estado'                    => 'estado',
            'motivo_baja'               => 'motivo de baja',
            'usuario_baja'              => 'usuario de baja',
            'fecha_baja'                => 'fecha de baja',
            'observacion'               => 'observación',
            'valvula'                   => 'válvula',
            'regulador'                 => 'regulador',
            'manometro'                 => 'manómetro',
            'flujometro'                => 'flujómetro',
            'frasco_humidificador'      => 'frasco humidificador',
            'carro_portable'            => 'carro portable',

            // Temp attributes
            'nueva_disponibilidad'      => 'nueva disponibilidad (m3)'
        ];
    }
//    protected function prepareForValidation()
//    {
//        if($this->contenedor)
//        {
//            $this->merge($this->contenedor);
//        }
//    }
}
