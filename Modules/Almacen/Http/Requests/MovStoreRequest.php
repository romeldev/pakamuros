<?php

namespace Modules\Almacen\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class MovStoreRequest extends FormRequest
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
        $tipo_doc_id = $this->request->get('tipo_documento_id');
        $is_salida = $this->request->get('tipo_movimiento') == 'S';
        return [
            'id'                       => 'nullable',
            'inventario_origen_id'     => 'required',
            'inventario_destino_id'    => 'required',
            'tipo_movimiento'          => 'required',
            'tipo_concepto_id'         => 'required',
            'tipo_documento_id'        => 'required',
            'estado_movimiento_id'     => 'required',
            'empleado_id'              => 'nullable',
            'empleado_responsable_id'  => $is_salida ? 'required':'nullable',
            'codigo_documento'         => $tipo_doc_id == 1 ? 'nullable' : 'required',
            'descripcion'              => 'nullable',
        ];
    }

    /**
     * Como se mostrara el mensaje
     * @return array
     */
    public function attributes()
    {
        return [
            'inventario_origen_id'   => 'inventario origen',
            'inventario_destino_id'  => 'ivnentario destino',
            'empleado_responsable_id'=> 'empleado responsable',
            'tipo_concepto_id'       => 'tipo concepto',
            'tipo_documento_id'      => 'tipo documento',
            'estado_movimiento_id'   => 'estado movimiento',
            'codigo_documento'       => 'cod. doc.',
        ];
    }
}
