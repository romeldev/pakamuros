<?php

namespace Modules\Common\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DesocuparCamaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        

        return [];
    }

    

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $cama = $this->route('cama');




                dd($cama);

                // $servicioIngreso = Servicio::find($this->IdServicioIngreso);
                // $paciente = Paciente::find($this->IdPaciente);

                // if( $errors = $servicioIngreso->validarSexoYEdad($paciente->IdTipoSexo, $this->IdTipoEdad, $this->Edad) ){
                //     foreach($errors as $key => $message) $validator->errors()->add('IdServicioIngreso', $message);
                // }
            });
        }
    }
}
