<?php

namespace Modules\Almacen\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class InventarioRequest extends FormRequest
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
        $almacen_id = $this->request->get('almacen_id');
        $id = $this->request->get('id');
        Validator::extend('uniquenumberforalmacen', function ($attribute, $value, $parameters, $validator) use ($almacen_id) {
            $count = DB::table('alm_inventarios')->where('numero_inventario', $value)
                ->where('almacen_id', $almacen_id)
                ->count();
            return $count === 0;
        });
        return [
            'almacen_id'            => 'required',
            'numero_inventario'     => "required|numeric|".(is_null($id) ? 'uniquenumberforalmacen:numero_inventario,numero_inventario':''),
            'fecha_cierre'          => 'nullable',
            'fecha_creacion'        => 'required',
            'fecha_modificacion'    => 'nullable',
            'estado_inventario_id'  => 'required',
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
