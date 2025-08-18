<?php

namespace Modules\Procedimiento\Http\Requests;

use App\SIGH\Models\Maestra\DestinoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Foundation\Http\FormRequest;

class EgresoRequest extends FormRequest
{

    public $orden;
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
        $this->orden = $this->route('orden');
        $rules = [
            'Complicacion' => 'required|boolean',
            'ComplicacionText' => 'required_if:Complicacion,true',
            //'Condicion' => 'required',
            //'OtraCondicion' => 'required_if:Condicion,OT',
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

        if($this->orden->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA){
            $rules['FechaHoraEgreso'] = 'required|date';
            $rules['IdDestinoAtencion'] = 'required|integer';
            $rules['IdCondicionAlta'] = 'required|integer';
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $diagnosticos = $this->orden->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA ? $this->orden->AtencionProcedimiento->DiagnosticosIngresoProc : $this->orden->DiagnosticosIngresoProc;
                // validar que al menos tenga un diagnostico
                if($diagnosticos->count()==0) {
                    $validator->errors()->add('Diagnosticos', 'La atencion no tiene diagnósticos');
                }

                // DESTINO REFERENCIA
                $atencion = $this->orden->AtencionProcedimiento;
                if($this->IdDestinoAtencion){
                    $atencion->IdDestinoAtencion = $this->IdDestinoAtencion;
                    if ($atencion->DestinoAtencion->Codigo == 'R' && ($atencion->RecetasServ->count() > 0 || $atencion->SolicitudesAnato->count() > 0)) {
                        $validator->errors()->add('Diagnosticos', 'La atención con destino referencia no debe contener solicitudes');
                    }
                }

                // DESTINO ES HOSPITALIZACION
                if($atencion->DestinoAtencion->Codigo == 'H'){

                    $addError = fn($msg) => $validator->errors()->add('Hospitalizacion', $msg);
                    if($atencion->RecetasFarm->count() > 0) $addError("Eliminar las Recetas");
                    if($atencion->RecetasServ->count() > 0) $addError("Eliminar las Solicitudes de Apoyo Dx");
                    if($atencion->SolicitudesAnato->count() > 0) $addError("Eliminar las Solicitudes de Anatomía Patológica");

                    $codePorcedicmiento = $atencion->Procedimientos->pluck('Producto.Codigo')->values();

                    if($codePorcedicmiento->isNotEmpty() && $codePorcedicmiento->diff(DestinoAtencion::CP_HOSPITALIZACION)->isNotEmpty()) $addError("Sólo puede usar los procedimientos: ['99214', '99215']");
                    
                }

            });
        }
    }
}
