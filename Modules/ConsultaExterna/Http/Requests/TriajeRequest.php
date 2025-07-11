<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Cita;
use App\SIGH\Models\ConsultaExterna\TriajeCe;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\TriajeValorNormal;
use Modules\Emergencia\Models\TriajeVariable;
use Illuminate\Validation\Rule;
use Modules\Common\Models\Consultorio;
use Modules\Facturacion\Models\EstadoFacturacion;
use Modules\Facturacion\Models\FuenteFinanciamiento;
use Modules\Facturacion\Models\OrdenServicio;
use Modules\Facturacion\Models\PuntoCarga;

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

    public $atencion = null;

    public function rules()
    {
        $now = now()->format('Y-m-d');
        $this->atencion = Atencion::find($this->IdAtencion);

        $rules = [
            'IdAtencion' => [
                'required',
                'integer',
                'exists:sigh.Atenciones,IdAtencion,IdTipoServicio,'.TipoServicio::CONSULTORIOS_EXTERNA
            ],
            'NroHistoria' => ['required'],
            'Temperatura' => ['required', 'numeric', 'between:0,45', 'regex:/^[0-9]{1,2}(\.[0-9]{1,2})?$/'],
            'Peso' => ['required', 'numeric','between:0,250', 'regex:/^[0-9]{1,3}(\.[0-9]{1,3})?$/' ],
            'Talla' => ['required', 'numeric','between:0,250', 'regex:/^[0-9]{1,3}(\.[0-9]{1,3})?$/'],
            'Pulso' => ['required', 'integer','between:0,220' ],
            'SatO2' => ['required', 'integer', 'between:0,100' ],
            'FrecCardiaca' => [ 'nullable', 'integer','between:0,220' ],
            'FrecRespiratoria' => ['required', 'integer','between:0,100' ],
            
            // 'CondicionMaterna' => 'integer',


        //    'CondicionMaterna' => 'required|integer',
           

            'Fecha' =>'required|date|date_equals:'.$now,
            'Presion' => 'nullable|regex:/^\d{1,3}\/\d{1,3}$/',
        ];
        // Agregar validación condicional para condición materna
        if ($this->atencion && $this->atencion->Paciente && $this->atencion->Paciente->IdTipoSexo == 2) {
            $rules['IdCondicionMaterna'] = 'required|integer|in:0,1,2';
        }
        $rules = $this->validarValoresNormales($rules);


        //$atencion = Atencion::find($this->IdAtencion);
        $triaje = TriajeCe::find($this->IdAtencion);
        $esNuevo = !($triaje && $triaje->TriajeFecha);

        if($esNuevo && $this->atencion && $this->atencion->idFuenteFinanciamiento== FuenteFinanciamiento::SIS){
            $rules['Filiacion.IdSiaSis'] = 'required';
            $rules['Filiacion.FechaCaducidad'] = 'nullable|date|after_or_equal:'.$now;
        }

        if($this->atencion->Edad >= 12) {
            $rules['Pab'] = 'nullable|integer|gte:30';
        }else {
            $rules['Pab'] = 'nullable|integer|gte:30';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'Fecha.date_equals' => 'El triaje solo puede ser registrado el mismo día de la cita',
            'Filiacion.FechaCaducidad.after_or_equal' => 'La filiacion SIS a expirado a la fecha de hoy',
            // 'CondicionMaterna.required' => 'Debe seleccionar una opción para la condición materna',
            // 'CondicionMaterna.integer' => 'La condición materna debe ser un valor numérico válido',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                // $this->validarSisActivo();

                $this->validarPagosPendientes();
                $this->validarAtencion();
            });
        }
    }

    public function validarPagosPendientes()
    {
        $atencion = Atencion::find($this->IdAtencion);

        $consultorio = Consultorio::find($atencion->IdServicioIngreso);

        $costoCeroCe = $consultorio->CostoCeroCE==='S';

        $generaPago = $atencion->TipoFinanciamiento->GeneraPago==1;

        if($generaPago && $costoCeroCe==false) {
            $ordenServicio = OrdenServicio::where('IdCuentaAtencion', $atencion->IdCuenta)
                ->where('IdPuntoCarga', PuntoCarga::ADMISION_CE)
                ->first();
            $ordenServicioPago = $ordenServicio? $ordenServicio->ordenesServicioPago()->with('EstadoFacturacion')->first(): null;

            if($ordenServicioPago==null) {
                $this->validator->errors()->add('IdOrdenPago', 'La cuenta de atencion no tiene registro de pago');
                return;
            }else {
                $serviciosPagoTotal = $ordenServicioPago->serviciosPago->sum('Total');


                if($ordenServicioPago->EstadoFacturacion->IdEstadoFacturacion != EstadoFacturacion::PAGADO && $serviciosPagoTotal>0) {
                    $this->validator->errors()->add('IdOrdenPago', 'La orden de pago no esta facturada');
                    return;
                }
            }
        }

    }

    public function validarValoresNormales($rules)
    {
        $valoresNormales = TriajeValorNormal::valoresNormales($this->IdTipoSexo, $this->IdTipoEdad, $this->Edad);

        // if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::PS) ){
        //     foreach($rulesTmp as $key => $rule) $rules['PresionSistolica'][] = $rule;
        // }

        // if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::PD) ){
        //     foreach($rulesTmp as $key => $rule) $rules['PresionDiastolica'][] = $rule;
        // }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::TEMP) ){
            foreach($rulesTmp as $key => $rule) $rules['Temp'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::PESO) ){
            foreach($rulesTmp as $key => $rule) $rules['Peso'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::TALLA) ){
            foreach($rulesTmp as $key => $rule) $rules['Talla'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::PULSO) ){
            foreach($rulesTmp as $key => $rule) $rules['Pulso'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::FC) ){
            foreach($rulesTmp as $key => $rule) $rules['Fc'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::FR) ){
            foreach($rulesTmp as $key => $rule) $rules['Fr'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::SAT) ){
            foreach($rulesTmp as $key => $rule) $rules['Sato2'][] = $rule;
        }

        return $rules;
    }

    public function validarMinMax($valoresNormales, $keyVN)
    {
        $rules = [];

        if($vnPS = $valoresNormales->firstWhere('IdTriajeVariable', $keyVN)) {

            $min = $vnPS->ValorCoherenteMinimo;
            $max = $vnPS->ValorCoherenteMaximo;

            if($min!==null) {
                $min = (int) $min;
                $rules[] = "gte:$min";
            }

            if($max!==null) {
                $max = (int) $max;
                $rules[] = "lte:$max";
            }
        }
        return $rules;
    }

    public function validarAtencion(){
        if($this->atencion->FechaEgreso){
            $this->validator->errors()->add('message', 'El Paciente ya fue atendido');
            return;
        }
        
    }


}
