<?php

namespace Modules\Farmacia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InventarioCabeceraDetalleRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    // }
    public function rules()
    {
        return [
            //
            'idInventario' => 'nullable|integer',
            'idProducto' => 'nullable|integer',
            'Lote'=> 'nullable|string',
            'FechaVencimiento' => 'nullable|date_format:Y-m-d',
            'IdTipoSalidaBienInsumo' => 'nullable|integer',
            'Cantidad' => 'nullable|integer',
            'Precio' => 'nullable|float',
            'RegistroSanitario' => 'nullable|string',
            'CantidadSaldo' => 'nullable|integer',
            'CantidadFaltante' => 'nullable|integer',
            'CantidadSobrante' => 'nullable|integer',
            'EsHistoricoSaldo' => 'nullable|integer',
            //

        ];
    }


}
