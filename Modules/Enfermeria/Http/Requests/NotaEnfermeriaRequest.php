<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\TriajeValorNormal;
use Modules\Emergencia\Models\TriajeVariable;

class NotaEnfermeriaRequest extends FormRequest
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
            //  'IdAtencion' => 'required|integer',
           // 'IdEmpleado' => 'required|integer',
          //  'SecuenciaEstancia' => 'required|integer',
            //'FechaApertura' => 'required|date',
              //'FechaCierre' => 'required|date',
            // 'DatosSubjetivos' => 'required',
            // 'DatosObjetivos' => 'required',
            // 'Observacion' => 'required',
         //  'IdSignoVital' => 'required|integer',
        ];

       

        return $rules;
    }



 



}
