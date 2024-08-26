<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\Models\Paciente;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Receta;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Facturacion\Models\PuntoCarga;

class RecetaVinculadaRequest extends FormRequest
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
            'IdRecetaV' => 'required|exists:sigh.RecetaCabecera,idReceta',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'IdRecetaV.required' => 'Ingrese N° de orden.',
            'IdRecetaV.exists' => 'N° de orden no existe.',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails()) {
            $validator->after(function ($validator) {

                if($this->action =='ver') return;
                $receta = Receta::find($this->IdRecetaV);

                if(!$receta->Atencion->IdAtencion){
                    $validator->errors()->add('IdRecetaV', 'Orden sin IdAtencion');
                    return;
                }
                $paciente = Paciente::find($receta->Atencion->IdPaciente);

                if( $paciente->IdPaciente != $this->IdPaciente){
                    $validator->errors()->add('IdRecetaV', 'Orden no pertenece al paciente');
                    return;
                }

                if ($receta->IdPuntoCarga == PuntoCarga::FARMACIA ) {
                    $validator->errors()->add('IdRecetaV', 'Orden pertence a farmacia'); 
                    return false;
                }

                if(Atencion::where('IdRecetaV',$this->IdRecetaV)->where('FechaEgreso','<>',null)->first()){
                    $validator->errors()->add('IdRecetaV', 'Orden ya fue vinculada');
                    return;
                }

            });
        }
    }
}
