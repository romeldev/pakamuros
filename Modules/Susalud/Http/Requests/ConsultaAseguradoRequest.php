<?php

namespace Modules\Susalud\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Susalud\Services\AcreditacionService;

class ConsultaAseguradoRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'idReceptor' => 'required|string',
        ];

        if($this->tiDocumento) {
            $rules['nuDocumento'] = 'required|digits_between:8,15';
        } else {
            $rules['apPaternoPaciente'] = 'required|string';
            $rules['noPaciente'] = 'required|string';
            $rules['apMaternoPaciente'] = 'sometimes|string';
        }


        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                // $acreditacionService = app(AcreditacionService::class);
                // if($this->tiDocumento) {
                //     $acreditacion = $acreditacionService->findByDocumento(
                //         $this->idReceptor,
                //         now(),
                //         $this->tiDocumento,
                //         $this->nuDocumento,
                //         false
                //     );
                //     if($acreditacion) {
                //         $validator->errors()->add('nuDocumento', 'Ya existe una acreditación para este documento el día de hoy.');
                //     }   
                // } else {
                //     $acreditacion = $acreditacionService->findByApellidosNombres(
                //         $this->idReceptor,
                //         now(),
                //         $this->apPaternoPaciente,
                //         $this->apMaternoPaciente,
                //         $this->noPaciente,
                //         false
                //     );
                //     if($acreditacion) {
                //         $validator->errors()->add('noPaciente', 'Ya existe una acreditación con estos datos el día de hoy.');
                //     }  
                // }
            });
        }
    }
}
