<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TriajeShowResource extends JsonResource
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
            // DATOS ATENCION
            'IdTriaje' => $this->IdTriaje,
            'IdServicioTriaje' => $this->IdServicioTriaje,
            'Tipo' => $this->Tipo,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdServicio' => $this->IdServicio,
            'TipoAtencion' => $this->TipoAtencion,
            'TipoAtencionText' => $this->TipoAtencionText,
            'IdServicio' => $this->IdServicio,
            'IdCama' => $this->IdCama,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'IdEmpleado' => $this->IdEmpleado,
            'IdAsistente' => $this->IdAsistente,
            'IdMotivoAtencion' => $this->IdMotivoAtencion,
            'IdAtencion' => $this->IdAtencion,

            // PACIENTE
            'SinHistoria' => $this->SinHistoria,
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
            'IdPaciente' => $this->IdPaciente,
            'IdTipoEdad' => $this->IdTipoEdad,
            'IdTipoSexo' => $this->IdTipoSexo,
            'Edad' => $this->Edad,

            // SIGNOS VITALES
            'Presion' => $this->Presion,
            'Temp' => $this->Temp,
            'Peso' => $this->Peso,
            'Talla' => $this->Talla,
            'Pulso' => $this->Pulso,
            'Sato2' => $this->Sato2,
            'Fc' => $this->Fc,
            'Fr' => $this->Fr,
            // GETTERS
            'PresionSistolica' => $this->PresionSistolica,
            'PresionDiastolica' => $this->PresionDiastolica,

            // ANAMNESIS
            'MotivoConsulta' => $this->MotivoConsulta,
            'TiempoEnfermedad' => $this->TiempoEnfermedad,
            'Relato' => $this->Relato,
            'Antecedentes' => $this->Antecedentes,
            'EFGeneral' => $this->EFGeneral,
            'EFRespiratorio' => $this->EFRespiratorio,
            'EFCardiovascular' => $this->EFCardiovascular,
            'EFAbdomen' => $this->EFAbdomen,
            'EFNeurologico' => $this->EFNeurologico,
            'EFGenitorurinario' => $this->EFGenitorurinario,
            'EFLocomotor' => $this->EFLocomotor,
            'EFOtros' => $this->EFOtros,
            'Evolucion' => $this->Evolucion,
            'created_at' => $this->created_at,

            'Foto' => $this->FotoB64,

            'IdSiaSis' => $this->IdSiaSis,
            'CodigoEstablAdscripcion' => $this->CodigoEstablAdscripcion,

            // new
            'IdResponsable' => $this->IdResponsable,
            'IdCausaExternaMorbilidad' => $this->IdCausaExternaMorbilidad,
            'FechaNacimiento' => $this->FechaNacimiento,
            'Telefono' => $this->Telefono,
            'Acompaniante' => $this->Acompaniante,
            'AcompanianteParentesco' => $this->AcompanianteParentesco,

            // RELACIONES
            'Empleado' => $this->empleado->ApellidosNombres,
            'Servicio' => $this->servicio->Nombre,
            'EsObservacionEmergencia' => $this->servicio->EsObservacionEmergencia,
            'OrigenAtencion' => $this->origenAtencion->Descripcion,
            'TipoGravedad' => $this->tipoGravedad->Descripcion,
            'TipoSexo' => $this->tipoSexo->Descripcion,
            'EdadText' => $this->EdadText,

            

            'diagnosticos' => $this->triajeDiagnosticos->map(function($item){
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'IdSubclasificacionDx' => $item->IdSubclasificacionDx,
                    'Diagnostico' => $item->diagnostico->Descripcion,
                    'CodigoDiagnostico' => trim($item->diagnostico->CodigoCIE10),
                    'SubclasificacionDx' => $item->subclasificacionDx->Descripcion,
                ];
            }),
        ];
    }
}
