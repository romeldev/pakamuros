<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Servicio;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\Triaje;
use Modules\Emergencia\Models\TriajeValorNormal;
use Modules\Emergencia\Models\TriajeVariable;

class PreAdmisionRequest extends FormRequest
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
            'IdServicioTriaje' => 'required',
            'IdOrigenAtencion' => 'required',

            // PACIENTE
            'IdDocIdentidad' => 'required',
            'IdTipoEdad' => 'required',
            'IdTipoSexo' => 'required',
            'Edad' => 'required|integer',

            'ApellidoPaterno' => 'required',
            'ApellidoMaterno' => 'required',
            'Nombres' => 'required',
        ];

        if($this->Telefono) {
            $rules['Telefono'] = ['digits_between:6,15'];
        }

        if($this->IdDocIdentidad!=0) { // CON DOCUMENTO
            $rules['NroDocumento'] = 'required|numeric';
            $rules['FechaNacimiento'] = 'required';
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $servicioTriaje = Servicio::find($this->IdServicioTriaje);
                if( $errors = $servicioTriaje->validarSexoYEdad($this->IdTipoSexo, $this->IdTipoEdad, $this->Edad)){
                    foreach($errors as $key => $message) $validator->errors()->add('IdServicioTriaje', $message);
                }
                
            });
        }
    }
}
