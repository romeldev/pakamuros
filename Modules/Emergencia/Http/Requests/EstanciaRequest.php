<?php

namespace Modules\Emergencia\Http\Requests;

use App\Rules\DiagnosticoSexoEdad;
use App\Rules\ServicioSexoEdad;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Servicio;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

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
        $atencion = Atencion::find($this->IdAtencion)?? new Atencion();

        $rules = [
            'IdAtencion' => 'required',
            'IdServicio' => ['required', new ServicioSexoEdad($atencion->Paciente->IdTipoSexo, $atencion->IdTipoEdad, $atencion->Edad)],
            'IdMedicoEnvia' => 'required',
            'IdDiagnostico' => ['required', new DiagnosticoSexoEdad($atencion->Paciente->IdTipoSexo, $atencion->IdTipoEdad, $atencion->Edad)],
            'FechaHoraRecepcion' => ['required', 'date' ],
            // 'FechaHoraRecepcion' => ['required', 'date_format:Y-m-d\TH:i', "before_or_equal:now" ],
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $atencion = Atencion::find($this->IdAtencion);
                $servicio = Servicio::find($this->IdServicio);

                if( $errors = $this->validarServicioDistinto($atencion, $servicio) ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }

                if( $errors = $this->validarFechaTransferencia($atencion) ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }
            });
        }
    }

    public function validarServicioDistinto(Atencion $atencion, Servicio $servicio)
    {
        $errors = null;

        $ultimaEstancia = $atencion->estancias()
        ->when($this->IdEstanciaHospitalaria, function($query){
            return $query->where('IdEstanciaHospitalaria', '<>', $this->IdEstanciaHospitalaria);
        })
        ->orderBy('Secuencia', 'desc')->first();

        if($ultimaEstancia->IdServicio == $servicio->IdServicio) {
            $errors['IdServicio'][] = "El paciente ya se encuentra en este servicio";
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
}
