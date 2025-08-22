<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Foundation\Http\FormRequest;
use App\SIGH\Models\Maestra\TipoReferencia;

class AdmisionRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        //$refOrigenes = [21/*, 22, 35, 55*/];
        $origenAtencion = OrigenAtencion::find($this->IdOrigenAtencion);

        $rules = [
            'IdPaciente' => 'required',
            'IdTipoServicio' => 'required',
            'IdOrigenAtencion' => 'required',
            'IdServicioIngreso' => 'required',
            'IdMedicoIngreso' => 'required',
            'IdFuenteFinanciamiento' => 'required',
            'IdTipoFinanciamiento' => 'required',
            'IdTipoEdad' => 'required',
            'Edad' => 'required|integer|gte:0',
        ];

        if($this->IdTipoServicio === TipoServicio::EMERGENCIA) {
            $rules['IdTipoGravedad'] = 'required';
            $rules['Causas.IdCausaExternaMorbilidad'] = 'required';
        }

        //if( in_array($this->IdOrigenAtencion, $refOrigenes) ){
        if( optional($origenAtencion)->Codigo === 'R' ){
            $rules['IdTipoReferenciaOrigen'] = 'required';
            $rules['NroReferenciaOrigen'] = ['required'];
            $rules['IdEstablecimientoOrigen'] = 'required';
            $rules['FechaReferencia'] = 'nullable|date';
            if($this->IdTipoReferenciaOrigen) {
                if(param('ADMISION.VALIDA_REFERENCIA') && $this->IdTipoReferenciaOrigen==TipoReferencia::MINSA) {
                    $rules['IdReferenciaOrigen'] = 'required';
                }
            }
        }

        if( $this->FechaHoraIngreso ){
            $rules['FechaHoraIngreso'] = ['date_format:Y-m-d\TH:i', 'before_or_equal:now'];
        }


        if($this->IdTipoServicio === TipoServicio::HOSPITALIZACION) {
            $rules['DiagnosticosIngreso'] = 'required|array|min:1';
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                /*$servicioIngreso = Servicio::find($this->IdServicioIngreso);
                $paciente = Paciente::find($this->IdPaciente);

                if( $errors = $servicioIngreso->validarSexoYEdad($paciente->IdTipoSexo, $this->IdTipoEdad, $this->Edad) ){
                    foreach($errors as $key => $message) $validator->errors()->add('IdServicioIngreso', $message);
                }*/

                if(!$this->validarSexoEdadEnServicio($validator)) return;
            });
        }
    }

    public function validarSexoEdadEnServicio($validator){

        $servicioIngreso = Servicio::find($this->IdServicioIngreso);
        $paciente = Paciente::find($this->IdPaciente);

        if( $errors = $servicioIngreso->validarSexoYEdad($paciente->IdTipoSexo, $this->IdTipoEdad, $this->Edad) ){
            foreach($errors as $key => $message){
                $validator->errors()->add('IdServicioIngreso', $message);
            }
            return false; 
        }
        return true;
    }
}
