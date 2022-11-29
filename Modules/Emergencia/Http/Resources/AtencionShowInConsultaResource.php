<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionShowInConsultaResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'IdTipoGravedad' => $this->idTipoGravedad,
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,

            // Relaciones
            'TipoServicio' => $this->tipoServicio->Descripcion,
            'Origen' => $this->origen->Descripcion,
            'ServicioIngreso' => $this->servicioIngreso->Nombre,
            'MedicoIngreso' => $this->medicoIngreso->empleado->ApellidosNombres,
            'Gravedad' => $this->gravedad->Descripcion,
            'FuenteFinanciamiento' => $this->fuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $this->tipoFinanciamiento->Descripcion,

            'IdEstanciaActual' => $this->estanciaActual->IdEstancia,
            'IdServicioActual' => $this->estanciaActual->IdServicio,
            'IdMedicoActual' => $this->estanciaActual->IdMedicoRecibe,
            'LlegoAlServicioActual' => $this->estanciaActual->LlegoAlServicio,
            'MedicoActual' => $this->estanciaActual->medicoRecibe->empleado->ApellidosNombres,
            'ServicioActual' => $this->estanciaActual->servicio->Nombre,

            // Paciente
            'paciente' => [
                'IdPaciente' => $this->paciente->IdPaciente,
                'ApellidosNombres' => $this->paciente->ApellidosNombres,
                'NroDocumento' => $this->paciente->NroDocumento,
                'NroHistoriaClinica' => $this->paciente->NroHistoriaClinica,
                'EdadText' => $this->paciente->EdadText,
                'Sexo' => $this->paciente->sexo->Descripcion,
                'Ocupacion' => $this->paciente->ocupacion->descripcion,
                'EstadoCivil' => $this->paciente->estadoCivil->Descripcion,
                'DocIdentidad' => $this->paciente->docIdentidad->Descripcion,
            ],

            // Ocupaciones
            'estancias' => $this->estancias()->with(['servicio', 'medicoRecibe.empleado', 'cama', 'diagnostico'])
                ->orderBy('Secuencia', 'desc')
                ->get()->map(function($estancia){
                    return [
                        'IdEstancia' => $estancia->IdEstancia,
                        'Secuencia' => $estancia->Secuencia,
                        'FechaHoraOcupacion' => $estancia->FechaHoraOcupacion,
                        'IdServicio' => $estancia->IdServicio,
                        'IdCama' => $estancia->IdCama,
                        'IdMedicoOrdena' => $estancia->IdMedicoOrdena,
                        'LlegoAlServicio' => $estancia->LlegoAlServicio,
                        'IdDiagnostico' => $estancia->IdDiagnostico,

                        // Relaciones
                        'Servicio' => $estancia->servicio->Nombre,
                        'MedicoOrdena' => $estancia->medicoRecibe->empleado->ApellidosNombres,
                        'Cama' => $estancia->cama->Codigo,
                        'Diagnostico' => $estancia->diagnostico->Descripcion,

                        'IdMedicoRecibe' => $estancia->IdMedicoRecibe,
                        'MedicoRecibe' => $estancia->medicoRecibe->empleado->ApellidosNombres,
                    ];
                }),
        ];
    }
}
