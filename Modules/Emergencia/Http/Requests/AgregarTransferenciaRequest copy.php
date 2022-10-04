<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\SIGHCommon\Atencion;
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
            'FechaRecepcion' => ['required', 'date', "before_or_equal:now"],
            'HoraRecepcion' => ['required' ],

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
                $atencion = $this->IdAtencion? Atencion::find($this->IdAtencion): null;
                $ocupaciones = self::orderedOcupaciones($this->ocupaciones);

                $fechaHoraServicioActual = $this->calFechaServicioActual($this->FechaIngreso.' '.$this->HoraIngreso, $ocupaciones);

                $fechaHoraServicioActual = Carbon::parse($fechaHoraServicioActual);
                $fechaHoraRecepcion = Carbon::parse($this->FechaRecepcion.' '.$this->HoraRecepcion);


                dd($fechaHoraServicioActual->format('d/m/Y H:i'), $fechaHoraRecepcion->format('d/m/Y H:i'));

                if( $fechaHoraRecepcion->lte($fechaHoraServicioActual) ){
                    $validator->errors()->add('FechaRecepcion', "La fecha de transferencia debe ser mayor a la fecha del servicio actual ". $fechaServicioActual->format('d/m/Y H:i'));
                }

                $IdServicioActual = $this->calIdServicioActual($this->IdServicioIngreso, $ocupaciones);

                if( $this->IdServicioRecepcion == $IdServicioActual) {
                    $validator->errors()->add('IdServicioRecepcion', "El Paciente ya se encuentra en este servicio");
                }

                // if($atencion){
                //     $fechaServicioActual = $this->calFechaServicioActual($this->FechaIngreso, $ocupaciones);
                //     // dd($fechaServicioActual);
                //     $rules['FechaRecepcion'] = ['required', 'date_format:Y-m-d\TH:i', "after:$fechaServicioActual", "before_or_equal:now" ];

                //     $IdServicioActual = $this->calIdServicioActual($this->IdServicioIngreso, $ocupaciones);

                //     //validar que el servicio transferido sea distinto al actual
                //     $rules['IdServicioRecepcion'] = ['required', 'not_in:'.$IdServicioActual];
                // }else {
                //     $rules['FechaRecepcion'] = ['required', 'date_format:Y-m-d\TH:i', "before_or_equal:now" ];
                //     $rules['IdServicioRecepcion'] = ['required'];
                // }

            });
        }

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
