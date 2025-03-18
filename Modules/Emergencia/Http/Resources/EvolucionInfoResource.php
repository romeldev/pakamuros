<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\InterconsultaShowResource;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Common\Http\Resources\RecetaServResource;

class EvolucionInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {$categorias = [
        1 => 'Apetito',
        2 => 'Sed',
        3 => 'Orina',
        4 => 'Deposicion'
    ];
        return [
            'IdAtencion' => $this->IdAtencion,
            'IdEvolucion' => $this->IdEvolucion,
            'IdServicio' => $this->IdServicio,
            'IdTipoServicio' => $this->Servicio->IdTipoServicio,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,
            'GeneraEnfermedadActual' => $this->GeneraEnfermedadActual,

            // (new)
            'Evolucion' => $this->Evolucion,
            'Subjetivo' => $this->Subjetivo,
            'Apreciacion' => $this->Apreciacion,
            'Plan' => $this->Plan,
            'EFGeneral' => $this->EFGeneral,
            'EFRespiratorio' => $this->EFRespiratorio,
            'EFCardiovascular' => $this->EFCardiovascular,
            'EFAbdomen' => $this->EFAbdomen,
            'EFNeurologico' => $this->EFNeurologico,
            'EFGenitourinario' => $this->EFGenitourinario,
            'EFLocomotor' => $this->EFLocomotor,
            'Otros' => $this->Otros,

            'Motivo' => $this->Motivo,
            'TiempoEnfermedad' => $this->TiempoEnfermedad,
            'Relato' => $this->Relato,
            'Antecedentes' => $this->Antecedentes,

            // RELACIONES
            'Servicio' => $this->Servicio->Nombre,
            'IdEspecialidad' => $this->Servicio->IdEspecialidad,
            'Medico' => $this->Medico->Empleado->ApellidosNombres,

            'Diagnosticos' => EvolucionDiagnosticoResource::collection($this->EvolucionDiagnosticos),
            'Dietas' => EvolucionDietaResource::collection($this->EvolucionDietas),
            'RecetasFarm' =>  RecetaFarmResource::collection($this->RecetasFarm),
            'RecetasServ' =>  RecetaServResource::collection($this->RecetasServ),
            'Prescripcion' => $this->Prescripcion,
            'Interconsultas' => InterconsultaShowResource::collection($this->EvolucionInterconsultas),

            'IdSignoVital' => $this->IdSignoVital,
            'SignoVital' => $this->SignoVital->only([
                'Presion',
                'Temp',
                'Peso',
                'Talla',
                'Pulso',
                'Sato2',
                'Fc',
                'Fr',
                'Fecha',
                'Pab'
            ]),


            'Rams' => $this->Extras['Rams']?? null,
            'Transfusiones' => $this->Extras['Transfusiones']?? null,

            'Procedimientos' => AtencionProcedimientoResource::collection($this->Procedimientos),

            'Indicaciones' => EvolucionIndicacionResource::collection($this->EvolucionIndicaciones),

            //'GeneraEnfermedadActual' => $this->GeneraEnfermedadActual,
            'SeHospitaliza' => $this->SeHospitaliza ? 'SI' : 'NO',
            'FuncionesBiologicas' => FuncionBiologicaResource::make($this->EvolucionFuncionBiologica), 
        ];
    }
}
