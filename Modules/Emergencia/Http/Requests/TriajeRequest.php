<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Servicio;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\Ingreso;
use Modules\Emergencia\Models\Triaje;

class TriajeRequest extends FormRequest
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
            'IdIngreso' => 'required',
            'IdEmpleado' => 'required',
            'TipoAtencion' => [ 'required', 'in:'.Triaje::tiposAtencion()->implode('value', ',') ],
            'IdTipoGravedad' => 'required',
            'IdCausaExternaMorbilidad' => 'required',
            'MotivoConsulta' => 'required',
        ];

        if($this->TipoAtencion != Triaje::TA_ALTA_DIRECTA){
            $rules['diagnosticos'] = 'required|array|min:1';
            $rules['diagnosticos.*.IdDiagnostico'] = 'required|integer';
            $rules['diagnosticos.*.IdSubclasificacionDx'] = 'required|integer';
            $rules['diagnosticos.*.IdOrdenDx'] = 'required|integer';
        }

        if($this->TipoAtencion==Triaje::TA_DERIVACION_SERVICIO){
            $rules['IdServicio'] = 'required';

            if($this->IdServicio && ($servicio = Servicio::find($this->IdServicio))) {
                if($servicio->EsObservacionEmergencia) {
                    $rules['IdCama'] = 'required|exists:sigh.camas,IdCama';
                    // $rules['IdCama'] = 'required|exists:sigh.camas,IdCama,IdEstadoCama,1';
                }
            }
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $diagnosticos = Diagnostico::whereIn('IdDiagnostico', collect($this->diagnosticos)->pluck('IdDiagnostico'))->get();

                $ingreso = Ingreso::find($this->IdIngreso);
                $IdTipoSexo = $ingreso->IdTipoSexo;
                $IdTipoEdad = $ingreso->IdTipoEdad;
                $Edad = $ingreso->Edad;

                foreach($this->diagnosticos as $index => $tDiagnostico)
                {
                    $diagnostico = $diagnosticos->firstWhere('IdDiagnostico', $tDiagnostico['IdDiagnostico']);
                    $errors = $diagnostico->validarSexoYEdad($IdTipoSexo, $IdTipoEdad, $Edad);
                    if( $errors = $diagnostico->validarSexoYEdad($IdTipoSexo, $IdTipoEdad, $Edad) ){
                        foreach($errors as $key => $message) $validator->errors()->add("diagnosticos.$index.IdDiagnostico", $message);
                    }
                }

                if( $this->TipoAtencion == Triaje::TA_CONSULTA_RAPIDA){
                    $servicio = Servicio::find($ingreso->IdServicioTriaje);
                    if( $errors = $servicio->validarSexoYEdad($IdTipoSexo, $IdTipoEdad, $Edad)){
                        foreach($errors as $key => $message) $validator->errors()->add('IdServicioTriaje', $message);
                    }
                }

                if( $this->TipoAtencion == Triaje::TA_DERIVACION_SERVICIO){
                    $servicio = Servicio::find($this->IdServicio);
                    if( $errors = $servicio->validarSexoYEdad($IdTipoSexo, $IdTipoEdad, $Edad)){
                        foreach($errors as $key => $message) $validator->errors()->add('IdServicio', $message);
                    }
                }

            });
        }
    }
}
