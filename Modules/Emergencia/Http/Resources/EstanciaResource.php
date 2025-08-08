<?php

namespace Modules\Emergencia\Http\Resources;

use App\SIGH\Models\Common\Estancia;
use Illuminate\Http\Resources\Json\JsonResource;

class EstanciaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdEstancia' => $this->IdEstancia,
            'Secuencia' => $this->Secuencia,
            'FechaRegistro' => $this->FechaRegistro,
            'FechaHoraOcupacion' => $this->FechaHoraOcupacion,
            'FechaHoraDesocupacion' => $this->FechaHoraDesocupacion,
            'IdServicio' => $this->IdServicio,
            'IdCama' => $this->IdCama,
            'IdAtencion' => $this->IdAtencion,
            'Recibido' => $this->Recibido,
            'IdDiagnostico' => $this->IdDiagnostico,

            'IdMedicoEnvia' => $this->IdMedicoEnvia,
            'IdMedicoRecibe' => $this->IdMedicoRecibe,

            'MedicoRecibe' => $this->MedicoRecibe->Empleado->ApellidosNombres,
            // Campo modificado con lógica condicional
            'MedicoEnvia' => $this->getMedicoEnvia(),

            // RELACIONES
            'Servicio' => $this->Servicio->Nombre,
            'ServicioEnvia' => $this->getServicioEnvia(),
            'Diagnostico' => optional($this->Diagnostico)->Descripcion,
            'CodigoDiagnostico' => optional($this->Diagnostico)->CodigoCIE10,
            'IdTipoServicio' => $this->Servicio->IdTipoServicio,
            'Cama' => new EstanciaCamaResource($this->Cama),
            'TieneSignos' => $this->SignosVitales ? $this->SignosVitales->count()  : 0,
            'TieneSignosObs' => $this->SignosVitalesObs ? $this->SignosVitalesObs->count()  : 0,
            'Especialidad' => $this->Servicio->Especialidad->Nombre,
        ];
    }
     private function getMedicoEnvia()
    {
        if ($this->Secuencia == 1) {
            if ($this->Servicio->IdTipoServicio == 2) {
                // Caso: Secuencia 1 y TipoServicio 2 (Médico de ingreso)
                return optional(optional(optional($this->atencion)->medicoIngreso)->empleado)->ApellidosNombres;
            } elseif ($this->Servicio->IdTipoServicio == 3) {
                // Caso: Secuencia 1 y TipoServicio 3 (Médico de egreso de atención anterior)
                return optional(optional(optional(optional($this->atencion)->atencionOrigen)->medicoEgreso)->empleado)->ApellidosNombres;
            }
        }
        
        // Caso por defecto (otras secuencias)
        return optional(optional($this->MedicoEnvia)->Empleado)->ApellidosNombres;
    }
    private function getServicioEnvia()
    {
        if ($this->Secuencia == 1) {
            if ($this->Servicio->IdTipoServicio == 2) {
                // Caso 1: Secuencia 1 y TipoServicio 2
                return optional(optional(optional(optional($this->atencion)->triajeIngreso)->ingreso)->servicioTriaje)->Nombre;
            } elseif ($this->Servicio->IdTipoServicio == 3) {
                // Caso 2: Secuencia 1 y TipoServicio 3
                return optional(optional(optional($this->atencion)->atencionOrigen)->servicioEgreso)->Nombre;
            }
        }
        elseif($this->Secuencia > 1) {
        // Caso 3: Obtener servicio de la estancia anterior
        $estanciaAnterior = Estancia::anterior($this->IdEstanciaHospitalaria);
        return optional(optional($estanciaAnterior)->Servicio)->Nombre ?? optional($this->Servicio)->Nombre;}
        else {return null;}
    }
}
