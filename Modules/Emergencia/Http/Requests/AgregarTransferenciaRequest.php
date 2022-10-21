<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\Servicio;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AgregarTransferenciaRequest extends FormRequest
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
            'IdMedicoOrdena' => 'required',
            'IdServicioRecepcion' => 'required',
            'IdMedicoRecepcion' => 'required',
            'FechaHoraRecepcion' => ['required', 'date_format:Y-m-d\TH:i', "before_or_equal:now"],

            'IdAtencion' => 'required',
            'FechaIngreso' => 'required',
            'HoraIngreso' => 'required',
            'IdServicioIngreso' => 'required',
        ];

        if($this->EsObservacionEmergencia){
            $rules['IdCamaRecepcion'] = 'required';
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                // $atencion = $this->IdAtencion? Atencion::find($this->IdAtencion): null;
                $ocupaciones = self::orderedOcupaciones($this->ocupaciones);
                $servicioRecepcion = Servicio::find($this->IdServicioRecepcion);

                $fechaHoraServicioActual = $this->calFechaServicioActual($this->FechaIngreso.' '.$this->HoraIngreso, $ocupaciones);
                $fechaHoraServicioActual = Carbon::parse($fechaHoraServicioActual);
                $fechaHoraRecepcion = Carbon::parse($this->FechaHoraRecepcion);

                if( $fechaHoraRecepcion->lte($fechaHoraServicioActual) ){
                    $validator->errors()->add('FechaHoraRecepcion', "La fecha de transferencia debe ser mayor a la fecha del servicio actual ". $fechaHoraServicioActual->format('d/m/Y H:i'));
                }

                $IdServicioActual = $this->calIdServicioActual($this->IdServicioIngreso, $ocupaciones);

                if( $this->IdServicioRecepcion == $IdServicioActual) {
                    $validator->errors()->add('IdServicioRecepcion', "El Paciente ya se encuentra en este servicio");
                }

                if( $errors = $this->validaEdadMaximaYSexoSegunServicioHosp($servicioRecepcion) ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }
            });
        }

    }

    private function validaEdadMaximaYSexoSegunServicioHosp($servicio)
    {
        $errors = null;
        // 1A, 2M, 3D, 4H
        $edadDiasFactores = [1 => 365, 2 => 30, 3 => 1, 4 => 0];
        $factor = $edadDiasFactores[$this->IdTipoEdad]?? 0;

        $edadEnDias = $this->Edad * $factor;

        // dd([
        //     'IdTipoEdad' => $this->IdTipoEdad,
        //     'Edad' => $this->Edad,
        //     'edadEnDias' => $edadEnDias,
        //     'EdadMinima' => $servicio->MinimaEdad,
        //     'maximaEdad' => $servicio->maximaEdad,
        // ]);

        if( !($edadEnDias >= $servicio->MinimaEdad && $edadEnDias <= $servicio->maximaEdad)) {
            $errors['IdServicioRecepcion'] = "La edad del paciente no aplica en este servicio";
        }

        if( $servicio->soloTipoSexo!=3 && $servicio->soloTipoSexo!=$this->IdTipoSexo ) {
            $errors['IdServicioRecepcion'] = "La sexo del paciente no aplica en este servicio";
        }

        return $errors;
    }

    private function validarSexoServicio($servicio)
    {

    }


    public static function orderedOcupaciones($ocupaciones)
    {
        $ocupaciones = isset( $ocupaciones[0])? $ocupaciones: [];
        $ocupaciones = collect($ocupaciones)->map(function($row) {
            $row['time'] = Carbon::parse($row['FechaOcupacion'].' '.$row['HoraOcupacion'])->format('U');
            return $row;
        })->sortBy(['time' => 'desc']);

        return $ocupaciones;
    }

    public function calIdServicioActual($IdServicioIngreso, $ocupaciones)
    {
        if($ocupaciones->count()) {
            $firstOcupacion = $ocupaciones->first();
            return $firstOcupacion['IdServicio'];
        }else {
            return $IdServicioIngreso;
        }
    }

    public function calFechaServicioActual($FechaHoraIngreso, $ocupaciones)
    {
        if($ocupaciones->count()) {
            $firstOcupacion = $ocupaciones->first();
            return $firstOcupacion['FechaOcupacion'].' '.$firstOcupacion['HoraOcupacion'];
        }else {
            return $FechaHoraIngreso;
        }
    }

    /**
     * Como se mostrara el mensaje
     * @return array
     */
    public function attributes()
    {
        return [
            'inventario_id'         => 'inventario',
            'ano_eje'               => 'Año de ejecución',
            'pecosa'                => 'pecosa'
        ];
    }
    /**
     * Espeficia el mensaje de un validación
     * @return array
     */
    public function messages()
    {
        return [
            'IdServicioRecepcion.not_in' => 'El paciente ya se encuentra en este servicio',
            'FechaRecepcion.before_or_equal' => 'La fecha de transferencia no puede ser mayor que la fecha actual',
        ];
    }
}
