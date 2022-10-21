<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\Diagnostico;
use App\SIGH\SIGHCommon\Servicio;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EstanciaRequest extends FormRequest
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
            'IdAtencion' => 'required',
            'IdMedicoOrdenaOrigen' => 'required',
            'IdMedicoOrdena' => 'required',
            'IdServicio' => 'required',
            // 'IdDiagnostico' => 'required',
            'FechaHoraRecepcion' => ['required', 'date_format:Y-m-d\TH:i', "before_or_equal:now" ],
        ];


        //validar sexo y edad en el servicio

        //validar que la fecha transferencia sea mayor a la ultima ocupacion

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $atencion = Atencion::find($this->IdAtencion);
                $servicio = Servicio::find($this->IdServicio);

                $IdTipoEdad = $atencion->IdTipoEdad;
                $Edad = $atencion->Edad;
                $IdTipoSexo = $atencion->paciente->IdTipoSexo;

                if( $errors = $this->validarServicioDistinto($atencion, $servicio) ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }

                if( $errors = $this->validarEdadSexoServicio($servicio, $IdTipoEdad, $Edad, $IdTipoSexo) ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }

                if( $errors = $this->validarFechaTransferencia($atencion) ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }

                if($this->IdDiagnostico){
                    $diagnostico = Diagnostico::find($this->IdDiagnostico);
                    if( $errors = $this->validarEdadSexoDiagnostico($diagnostico, $IdTipoEdad, $Edad, $IdTipoSexo) ){
                        foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                    }
                }
            });
        }
    }

    public function validarServicioDistinto(Atencion $atencion, Servicio $servicio)
    {
        $errors = null;
        $ultimaEstancia = $atencion->estancias()->orderBy('Secuencia', 'desc')->first();
        if($ultimaEstancia->IdServicio == $servicio->IdServicio) {
            $errors['IdServicio'][] = "El paciente ya se encuentra en este servicio";
        }
        return $errors;
    }

    public function validarEdadSexoDiagnostico(Diagnostico $diagnostico, $IdTipoEdad, $Edad, $IdTipoSexo)
    {

        $errors = null;

        $edadFactorDias = [1 => 365, 2 => 30, 3 => 1, 4 => 0];
        $factor = $edadFactorDias[$IdTipoEdad]?? 0;
        $edadEnDias = $Edad * $factor;

        $edadMin = $diagnostico->EdadMinDias;
        $edadMax = $diagnostico->EdadMaxDias;

        // if( !($edadEnDias >= $diagnostico->MinimaEdad && $edadEnDias <= $servicio->maximaEdad)) {
        //     $errors['IdServicio'][] = "La edad del paciente no aplica en este servicio";
        // }

        // dd([
        //     'DiagnosticoSexo' => $diagnostico->IdTipoSexo
        // ]);


        if($diagnostico->IdTipoSexo!=null && $diagnostico->IdTipoSexo != $IdTipoSexo) {
            $errors['IdDiagnostico'][] = "La sexo del paciente no aplica en este diagnostico";
        }

        return $errors;
    }

    public function validarFechaTransferencia(Atencion $atencion)
    {
        // la fecha de transferencia debe se mayor que la fecha del la ultiima ocupacion
        $errors = null;
        $lastServicio = $atencion->estancias()->orderBy('Secuencia', 'desc')->first();

        $fechaHoraServicioActual = Carbon::parse($lastServicio->FechaOcupacion->format('d-m-Y').' '.$lastServicio->HoraOcupacion);

        $fechaHoraRecepcion = Carbon::parse($this->FechaHoraRecepcion);
        // dd($fechaHoraServicioActual->format('d-m-Y H:i'), $fechaHoraRecepcion->format('d-m-Y H:i'));

        if( $fechaHoraRecepcion->lte($fechaHoraServicioActual) ){
            $errors['FechaHoraRecepcion'][] = "La fecha de transferencia debe ser mayor a la fecha del servicio actual ". $fechaHoraServicioActual->format('d/m/Y H:i');
        }
        return $errors;
    }

    public function validarEdadSexoServicio(Servicio $servicio, $IdTipoEdad, $Edad, $IdTipoSexo)
    {
        $errors = null;

        $edadFactorDias = [1 => 365, 2 => 30, 3 => 1, 4 => 0];
        $factor = $edadFactorDias[$IdTipoEdad]?? 0;
        $edadEnDias = $Edad * $factor;

        if( !($edadEnDias >= $servicio->MinimaEdad && $edadEnDias <= $servicio->maximaEdad)) {
            $errors['IdServicio'][] = "La edad del paciente no aplica en este servicio";
        }

        if( $servicio->soloTipoSexo!=3 && $servicio->soloTipoSexo!=$IdTipoSexo ) {
            $errors['IdServicio'][] = "La sexo del paciente no aplica en este servicio";
        }

        return $errors;
    }
}
