<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TriajeResource extends JsonResource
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
            'id' => $this->id,
            'anamnesis_id' => $this->anamnesis_id,
            'tipo' => $this->tipo,
            'presion' => $this->presion,
            'temp' => $this->temp,
            'peso' => $this->peso,
            'talla' => $this->talla,
            'pulso' => $this->pulso,
            'sato2' => $this->sato2,
            'fc' => $this->fc,
            'fr' => $this->fr,
            'tipo_servicio_id' => $this->tipo_servicio_id,
            'servicio_id' => $this->servicio_id,
            'empleado_id' => $this->empleado_id,
            'paciente_id' => $this->paciente_id,
            'atencion_id' => $this->atencion_id,
            'visita_id' => $this->visita_id,
            'created_at' => $this->created_at,

            'servicio_id_envio' => $this->servicio_id_envio,
            'origen_id' => $this->origen_id,
            'gravedad_id' => $this->gravedad_id,
            'edad' => $this->edad,
            'tipo_edad_id' => $this->tipo_edad_id,
            'sexo_id' => $this->sexo_id,

            'paciente_nuevo' => $this->paciente_id==null,


            
            //RELACIONES
            
            'empleado' => $this->Empleado->ApellidosNombres,
            'paciente' => $this->Paciente->ApellidosNombres,
            
            'nro_documento' => $this->Paciente->NroDocumento,
            'historia' => $this->Paciente->NroHistoriaClinica,

            'anamnesis' => [
                'motivo_consulta' => $this->anamnesis->motivo_consulta,
                'tiempo_enfermedad' => $this->anamnesis->tiempo_enfermedad,
                'relato' => $this->anamnesis->relato,
                'antecedentes' => $this->anamnesis->antecedentes,
                'ef_general' => $this->anamnesis->ef_general,
                'ef_respiratorio' => $this->anamnesis->ef_respiratorio,
                'ef_ardiovascular' => $this->anamnesis->ef_ardiovascular,
                'ef_abdomen' => $this->anamnesis->ef_abdomen,
                'ef_neurologico' => $this->anamnesis->ef_neurologico,
                'ef_genitorurinario' => $this->anamnesis->ef_genitorurinario,
                'ef_locomotor' => $this->anamnesis->ef_locomotor,
                'ef_otros' => $this->anamnesis->ef_otros,
                'evolucion' => $this->anamnesis->evolucion,
            ]
        ];
    }
}
