<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Maestra\DestinoAtencion;
use Illuminate\Foundation\Http\FormRequest;

class EgresoRequest extends FormRequest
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
        $this->atencion = $this->route('atencion');

        $rules = [
            // 'FechaHoraEgreso' => 'required|date|after:'. $atencion->FechaHoraIngreso->format('Y-m-d H:i'),
            'FechaHoraEgreso' => 'required|date',
            'IdDestinoAtencion' => 'required|integer',
            'ProximaCita' => [ 'required_if:IdDestinoAtencion,60,91', 'nullable', 'date',
                function ($attribute, $value, $fail) {
                    // Comparar solo la parte de fecha (ignorar hora)
                    $egresoDate = \Carbon\Carbon::parse($this->FechaHoraEgreso)->startOfDay();
                    $citaDate = \Carbon\Carbon::parse($value)->startOfDay();
                    
                    if ($citaDate->lessThan($egresoDate)) {
                        $fail('La próxima cita no puede ser anterior a la fecha de egreso');
                    }
                }
            ],
            'IdCondicionAlta' => 'required|integer',
        ];

        // if($this->IdDestinoAtencion) {
        //     if($destinoAtencion = DestinoAtencion::find($this->IdDestinoAtencion)) {
        //         if($destinoAtencion->Codigo == 'C' || $destinoAtencion->Codigo == 'R') {
        //             $rules['IdTipoReferencia'] = 'required|integer';
        //             $rules['IdEstablecimiento'] = 'required|integer';
        //             $rules['NroReferencia'] = 'nullable|string|max:20';
        //         }
        //     }
        // }

        return $rules;
    }

    // Mensajes personalizados
    public function messages()
    {
        return [
            'ProximaCita.required_if' => 'La Fecha es obligatoria si es Citado a Consulta Externa',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                // validar que al menos tenga un diagnostico
                if($this->atencion->AtencionDiagnosticos->count()==0) {

                    if($this->atencion->otrasActividades->count() == 0){
                        $validator->errors()->add('Diagnosticos', 'La atencion no tiene diagnósticos');
                    }
                        
                }
                // validar que la atencion tenga algun tipo de recurso consumido (medicamentos, apoyo_dx, solicitudes_procedimientos, solicitudes)

                if($this->IdDestinoAtencion){
                    $this->atencion->IdDestinoAtencion = $this->IdDestinoAtencion;
                    if ($this->atencion->DestinoAtencion->Codigo == 'R' && ($this->atencion->RecetasServ->count() > 0 || $this->atencion->SolicitudesAnato->count() > 0 || $this->atencion->ordenesTerapias->count() > 0)) {
                        $validator->errors()->add('Diagnosticos', 'La atención con destino referencia no debe contener solicitudes');
                    }
                }

                // NUEVA VALIDACIÓN:
                // Si el destino seleccionado es 10 y la atención tiene al menos una interconsulta, no permitirlo.
                // Usamos exists() para que la consulta sea eficiente.
                if ($this->IdDestinoAtencion && (int)$this->IdDestinoAtencion === 10) {
                    if ($this->atencion && $this->atencion->atencionInterconsultas() && $this->atencion->atencionInterconsultas()->exists()) {
                        $validator->errors()->add('IdDestinoAtencion', 'No se puede dar de alta si la atención tiene al menos una interconsulta.');
                    }
                }
                    
            });
        }
    }
}
