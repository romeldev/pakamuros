<?php

namespace Modules\Procedimiento\Http\Requests;

use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Facturacion\Models\PuntoCarga;

class BuscarSolicitudRequest extends FormRequest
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
        $rules = [
            'IdSolicitud' => 'required|integer',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $receta = Receta::find($this->IdSolicitud);

                if(!$receta) $validator->errors()->add('IdSolicitud', 'Solicitud no existe');
                if($receta->IdPuntoCarga == PuntoCarga::FARMACIA ) $validator->errors()->add('IdSolicitud', 'Solicitud es una recceta');
                if($receta->IdPuntoCarga != PuntoCarga::PROCEDIMIENTOS ) $validator->errors()->add('IdSolicitud', 'Solicitud no pertenece a procedimientos');
                if($receta->Atencion->IdTipoServicio == TipoServicio::CONSULTORIOS_EXTERNA ) $validator->errors()->add('IdSolicitud', 'Solicitud pertenece a consulta externa');

            });
        }
    }
}
