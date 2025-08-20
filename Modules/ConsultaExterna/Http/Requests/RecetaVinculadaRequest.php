<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\Models\Paciente;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\Servicio;
use Modules\Rehabilitacion\Models\OrdenTerapia;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Facturacion\Models\PuntoCarga;

class RecetaVinculadaRequest extends FormRequest
{
    public $atencion;
    protected $esTerapia = false;

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'IdRecetaV' => 'required',
            'IdServicioIngreso' => 'required|exists:sigh.Servicios,IdServicio'
        ];
    }

    public function messages()
    {
        return [
            'IdRecetaV.required' => 'Ingrese N° de orden.',
            'IdServicioIngreso.required' => 'El servicio de ingreso es obligatorio',
            'IdServicioIngreso.exists' => 'El servicio de ingreso no existe',
        ];
    }

    public function withValidator($validator)
    {
        if(!$validator->fails()) {
            $validator->after(function ($validator) {
                if($this->action == 'ver') return;
                
                // Obtener servicio de ingreso
                $servicioIngreso = Servicio::find($this->IdServicioIngreso);
                
                if (!$servicioIngreso) {
                    $validator->errors()->add('IdServicioIngreso', 'Servicio no encontrado');
                    return;
                }
                
                $this->esTerapia = (bool)$servicioIngreso->EsTerapia;
                $Terapia=$this->esTerapia;
                // VALIDACIÓN PARA TERAPIA
                if ($this->esTerapia) {
                    // dd($Terapia);
                    $this->validarTerapia($validator);
                } 
                // VALIDACIÓN PARA NO TERAPIA (comportamiento original)
                else {
                    // dd($Terapia);
                    $this->validarReceta($validator);
                }
            });
        }
    }

    protected function validarTerapia($validator)
    {
        // 1. Validar existencia de orden de terapia
        $ordenTerapia = OrdenTerapia::find($this->IdRecetaV);
        
        if (!$ordenTerapia) {
            $validator->errors()->add('IdRecetaV', 'La orden de terapia no existe');
            return;
        }
        
        // 2. Validar estados válidos
        $estadosValidos = [
            OrdenTerapia::ESTADO_REGISTRADO, 
            OrdenTerapia::ESTADO_FINALIZADO
        ];
        
        if (!in_array($ordenTerapia->Estado, $estadosValidos)) {
            $validator->errors()->add('IdRecetaV', 'La orden de terapia no está en un estado válido');
            return;
        }
        
        // 3. Validar que tenga procedimientos
        if (!$ordenTerapia->procedimientos()->exists()) {
            $validator->errors()->add('IdRecetaV', 'La orden de terapia no tiene procedimientos asociados');
            return;
        }
        
        // 4. Validar pertenencia al paciente
        if ($ordenTerapia->atencion->IdPaciente != $this->IdPaciente) {
            $validator->errors()->add('IdRecetaV', 'La orden de terapia no pertenece al paciente');
            return;
        }
        
        // 5. Validar que no esté vinculada (nueva lógica para terapia)
            if(Atencion::where('IdRecetaV',$this->IdRecetaV)->where('FechaEgreso','<>',null)->first()){
                $validator->errors()->add('IdRecetaV', 'Orden ya fue vinculada');
                return;
            }
        // if (Atencion::where('IdRecetaV', $this->IdRecetaV)
        //            ->whereNotNull('FechaEgreso')
        //            ->exists()) {
        //     $validator->errors()->add('IdRecetaV', 'La orden de terapia ya fue vinculada');
        //     return;
        // }
            
        
    }

    protected function validarReceta($validator)
    {
                if($this->action =='ver') return;
                $receta = Receta::find($this->IdRecetaV);

                if(!$receta->Atencion->IdAtencion){
                    $validator->errors()->add('IdRecetaV', 'Orden sin IdAtencion');
                    return;
                }
                $paciente = Paciente::find($receta->Atencion->IdPaciente);

                if( $paciente->IdPaciente != $this->IdPaciente){
                    $validator->errors()->add('IdRecetaV', 'Orden no pertenece al paciente');
                    return;
                }

                if ($receta->IdPuntoCarga == PuntoCarga::FARMACIA ) {
                    $validator->errors()->add('IdRecetaV', 'Orden pertence a farmacia'); 
                    return false;
                }

                if(Atencion::where('IdRecetaV',$this->IdRecetaV)->where('FechaEgreso','<>',null)->first()){
                    $validator->errors()->add('IdRecetaV', 'Orden ya fue vinculada');
                    return;
                }
    }
}