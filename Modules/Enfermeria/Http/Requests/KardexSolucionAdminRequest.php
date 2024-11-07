<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KardexSolucionAdminRequest extends FormRequest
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
        return [
            'IdSolucionAdministracion' => 'nullable|integer',
            'IdSolucion' => 'required|integer',
            'IdSeguimiento' => 'required|integer',
            'IdEstado' => 'required|integer',
            'IdTurno' => 'required|integer',
            'FechaHoraRegistro' => 'nullable|date',
            'FechaHoraInicio' => 'required|date',
            'FechaHoraFin' => 'nullable|date|after_or_equal:FechaHoraInicio',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $this->validateFechaHoraFin($validator);
            });
        }
    }

    private function validateFechaHoraFin($validator){
        $fechaHoraInicio = $this->input('FechaHoraInicio');
        $fechaHoraFin = $this->input('FechaHoraFin');
        if($fechaHoraFin != null && $fechaHoraFin < $fechaHoraInicio){
            $validator->errors()->add('FechaHoraFin', 'La fecha y hora de fin debe ser mayor o igual a la fecha y hora de inicio');
        }
    }



}
