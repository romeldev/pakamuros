<?php

namespace Modules\Almacen\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Almacen\Models\EstadoSolicitud;

class SolicitudStoreRequest extends FormRequest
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
        $estado_sol_id = $this->request->get('estado_solicitud_id');
        $estado_sol = EstadoSolicitud::find($estado_sol_id);
        return [
            'id'                        => 'nullable',
            'centro_costo_requiere_id'  => 'nullable',
            'centro_costo_requerido_id' => 'required',
            'inventario_requiere_id'    => 'required',
            'inventario_requerido_id'   => $estado_sol->is_discharge ? 'required': 'nullable',
            'estado_solicitud_id'       => 'required',
            'tipo_solicitud_id'         => 'required',
            'nro_referencia'            => 'nullable',
            'descripcion_solicitud'     => 'nullable',
            'descripcion_respuesta'     => 'nullable',
            'fecha_respuesta'           => 'nullable',
            'created_at'                => 'nullable',
            'detalles'                  => 'required',
        ];
    }

    /**
     * Como se mostrara el mensaje
     * @return array
     */
    public function attributes()
    {
        return [
            'centro_costo_requiere_id'  => 'Centro cos. requiere',
            'centro_costo_requerido_id' => 'Centro cos. requerido',
            'inventario_requiere_id'    => 'Inventario requiere',
            'inventario_requerido_id'   => 'Inventario requerido',
            'tipo_solicitud_id'         => 'Tipo Solicitud',
            'nro_referencia'            => 'N° Referencia',
            'detalles'                  => 'Detalles',
        ];
    }
}
