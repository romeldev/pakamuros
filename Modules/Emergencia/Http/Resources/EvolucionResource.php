<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EvolucionResource extends JsonResource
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
            'IdEvolucion' => $this->IdEvolucion,
            'IdAtencion' => $this->IdAtencion,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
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
            'Evolucion' => $this->Evolucion,

            'Motivo' => $this->Motivo,
            'TiempoEnfermedad' => $this->TiempoEnfermedad,
            'Relato' => $this->Relato,
            'Antecedentes' => $this->Antecedentes,
            'Secuencia' => $this->Secuencia,

            // RELACIONES
            'Servicio' => $this->Servicio->Nombre,
            'Medico' => $this->Medico->empleado->ApellidosNombres,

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
                'Pab',
                'Fecha',
            ]),

            'Rams' => $this->Extras['Rams']?? null,
            'Transfusiones' => $this->Extras['Transfusiones']?? null,
            'SeHospitaliza' => $this->SeHospitaliza ? 'SI' : 'NO',
            'FuncionesBiologicas' => FuncionBiologicaResource::make($this->EvolucionFuncionBiologica),
            'EstadoEvolucion' => $this->EstadoEvolucion,
            'Pronostico' => $this->Pronostico,
        ];
    }
}
