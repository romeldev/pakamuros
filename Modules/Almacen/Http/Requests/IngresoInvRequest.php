<?php

namespace Modules\Almacen\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class IngresoInvRequest extends FormRequest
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
        $ano_eje = $this->request->get('ano_eje');
        $is_pecosa = $this->request->get('input_type') == 'pecosa';
        Validator::extend('uniquepecosaforalmacen', function ($attribute, $value, $parameters, $validator) use ($ano_eje) {
            $count = DB::table('alm_ingresos_inv')->where('pecosa', $value)
                ->where('ano_eje', $ano_eje)
                ->count();
            return $count === 0;
        });
        return [
            'inventario_id' => 'required',
            'ano_eje'       => $is_pecosa ? 'required|numeric' : '',
            'centro_costo'  => $is_pecosa ? 'required|numeric' : '',
            'pecosa'        => $is_pecosa ? 'required|numeric|uniquepecosaforalmacen:pecosa,pecosa' : ''
        ];
    }

    /**
     * Como se mostrara el mensaje
     * @return array
     */
    public function attributes()
    {
        return [
            'inventario_id'         => 'inventario',
            'ano_eje'               => 'Año de ejecución',
            'pecosa'                => 'pecosa'
        ];
    }
    /**
     * Espeficia el mensaje de un validación
     * @return array
     */
    public function messages()
    {
        return [
            'pecosa.uniquepecosaforalmacen' => 'PECOSA YA PROCESADA',
        ];
    }
}
