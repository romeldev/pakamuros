<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\Models\Oxigeno\Movimiento;
use App\SIGH\Models\Common\FactOrdenServicio;
use Illuminate\Foundation\Http\FormRequest;
use Modules\ArchivoClinico\Models\MovimientoHistoria;

class AdmisionDestroyRequest extends FormRequest
{
    public $admision;
    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        $this->admision = $this->route('admision');

        $rules = [
            // 'author' => 'required',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $this->validarFecha($validator);

                $this->validarTriaje($validator);

                $this->validarMovimientoHistoria($validator);

                $this->validarAtencion($validator);

                $this->validarConsumos($validator);
            });
        }
    }

    public function validarFecha($validator){
        
        $now = now()->format('Y-m-d');
        if($this->admision->Cita->Fecha->format('Y-m-d') < $now){
            $validator->errors()->add('Cita', 'La Cita tiene fecha pasada');
            return false;
        }
        return true;
    }

    public function validarTriaje($validator)
    {
        $triaje = $this->admision->AtencionCe;

        if($triaje->TriajeFecha){
            $validator->errors()->add('Triaje', 'El paciente ya paso triaje en el servicio');
            return false;
        }
        return true;
    }

    public function validarMovimientoHistoria($validator)
    {
        $movSalida = MovimientoHistoria::where('IdAtencion', $this->admision->IdAtencion)
            ->where('IdPaciente', $this->admision->IdPaciente)
            ->where('IdServicioOrigen', 48)
            ->where('IdServicioDestino', $this->admision->IdServicioIngreso)
            ->where('IdMotivo', 1) // Atencion consultorios CE
            ->orderBy('FechaMovimiento', 'desc')
            ->first();

        if($movSalida) {
            // si salio para el servicio citado, validar que haya sido devuelta
            $movEntrada = MovimientoHistoria::where('IdAtencion', $this->admision->IdAtencion)
                ->where('IdServicioOrigen', $this->admision->IdServicioIngreso)
                ->where('IdServicioDestino', 48)
                ->where('IdPaciente', $this->admision->IdPaciente)
                ->where('IdMotivo', 9) // Devolucion al archivo
                ->orderBy('FechaMovimiento', 'desc')
                ->first();

            if($movEntrada==null){
                $validator->errors()->add('MovimientoHistoria', 'La admisión historia del paciente no fue devuelta al archivo');
                return false;
            }
            return true;
        }
        return true;
    }

    public function validarAtencion($validator)
    {
        if($this->admision->FechaEgreso){
            $validator->errors()->add('Atencion', 'La atencion ya registra egreso en el servicio');
            return false;
        }
        return true;
    }

    public function validarConsumos($validator)
    {
        $ordenes = FactOrdenServicio::where('IdCuentaAtencion', $this->admision->IdCuenta)
        ->whereIn('IdEstadoFacturacion', [4]) // 4: Pagado
        ->get();
        // TODO: tambien hay estados 9: Anulado registrados en db evaluar como se maneja

        if($ordenes->count()){
            $validator->errors()->add('Consumos', 'La cuenta ya tiene consumos en el servicio (ordenes: ' . $ordenes->implode('IdOrden', ', ') . ') ');
            return false;
        }
        return true;
    }
}
