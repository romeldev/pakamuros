<?php

namespace Modules\Refcon\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Refcon\Models\RecibirCita;

class RecibirCitaRequest extends FormRequest
{   
    public $atencion;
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
            'IdAtencion' => 'required|integer',
            'IdReferenciaOrigen' => 'required',
            'CodigoIpressOrigen' => 'required',
            'IdServicio' => 'required',
            'Fecha' => 'required',
            'Hora' => 'required',
            'Turno' => 'required',

            'Medico.CodigoDocumento' => 'required|integer|exists:RefDocumentos,Codigo',
            'Medico.NroDocumento' => 'required|digits_between:8,15',
            'Medico.ApellidoPaterno' => 'required|string|max:150',
            'Medico.ApellidoMaterno' => 'required|string|max:150',
            'Medico.Nombres' => 'required|string|max:150',
            'Medico.FechaNacimiento' => 'required|date_format:Y-m-d',
            'Medico.CodigoColegio' => 'required|string|exists:RefColegios,Codigo',
            'Medico.CodigoProfesion' => 'required|string|exists:RefProfesiones,Codigo',
            'Medico.CodigoSexo' => 'required|string|in:M,F',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $citaRefcon = RecibirCita::where('IdReferencia', $this->IdReferenciaOrigen)->first();

                if($citaRefcon){
                    $validator->errors()->add('IdReferenciaOrigen', 'El IdReferencia ya fue enviada a refcon');
                }

            });
        }
    }
}
