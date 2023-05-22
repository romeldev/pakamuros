<?php

namespace Modules\Almacen\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InventarioCabeceraStoreRequest extends FormRequest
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
        return [
            'inventario_id'     => 'required',
            'TIPO_BIEN'         => 'required',
            'GRUPO_BIEN'        => 'required',
            'CLASE_BIEN'        => 'required',
            'FAMILIA_BIEN'      => 'required',
            'ITEM_BIEN'         => 'required',
            'lote'              => 'required',
            'fecha_vencimiento' => 'required',
            'cantidad'          => 'required',
            'precio'            => 'required',
            'codigo_registro'   => 'required',
        ];
    }

    /**
     * Como se mostrara el mensaje
     * @return array
     */
    public function attributes()
    {
        return [
            'almacen_id'            => 'almacen',
            'numero_inventario'     => 'N° inventario',
            'fecha_cierre'          => 'fecha cierre',
            'fecha_creacion'        => 'fecha apertura',
            'fecha_modificacion'    => 'fecha modificación',
            'estado_inventario_id'  => 'estado inventario'
        ];
    }
    /**
     * Espeficia el mensaje de un validación
     * @return array
     */
    public function messages()
    {
        return [
            'numero_inventario.uniquenumberforalmacen' => 'N° inventario ya registrado en el almacen seleccionado',
        ];
    }
}
