<?php

namespace Modules\Center\Http\Resources\Json;

use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Center\Services\CTool;

class AtencionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $estabOrigen = $this->getEstabOrigen();
        $estabDestino = $this->getEstabDestino();

        return [
            'registro_id' => $this->IdAtencion,
            'tipo_servicio_id' => $this->IdTipoServicio,
            'fecha_hora' => $this->FechaHoraEgreso? $this->FechaHoraEgreso->format('Y-m-d H:i'): null,
            'ipress_codigo' => CTool::formatIpress( param('DATOS_GENERALES.CODIGO') ),
            'upss_codigo' => $this->ServicioIngreso->Especialidad->ServicioCatalogo->CodigoSuSalud,

            'financiador_id' => $this->getFinanciadorId(),
            'numero_seguro' => $this->idFuenteFinanciamiento===3? $this->DatosAdicionales->SisFiliacion->NroAfiliacion: null,

            'origen_atencion_id' => $this->IdOrigenAtencion,
            'destino_atencion_id' => $this->IdDestinoAtencion,

            'origen_ipress_codigo' => $estabOrigen['ipress_codigo'],
            'origen_numero_ref' => $estabOrigen['numero_ref'],
            'origen_estado_ref' => $estabOrigen['estado_ref'],

            'destino_ipress_codigo' => $estabDestino['ipress_codigo'],
            'destino_numero_ref' => $estabDestino['numero_ref'],
            'destino_estado_ref' => $estabDestino['estado_ref'],

            'fecha_prox_cita' => $this->DatosAdicionales->ProximaCita? $this->DatosAdicionales->ProximaCita->format('Y-m-d'): null,
            'observaciones' => $this->AtencionCe->CitaObservaciones,
            'derivacion_servicio' => null,

            'enfermedad' => $this->getEnfermedad(),
            'signos_vitales' => $this->getSignosVitales(),
            'examen_fisico' => $this->getExamenFisico(),
            'antecedentes' => $this->getAntecedentes(),
        ];
    }

    public function getFinanciadorId()
    {
        // 1	1   USUARIO
        // 2	3   S.I.S
        // 3	6   ESSALUD
        // 4	4   S.O.A.T
        // 5	11  SANIDAD F.A.P
        // 6	12  SANIDAD NAVAL
        // 7	13  SANIDAD EP
        // 8	7   SANIDAD PNP
        // 9	8   PRIVADOS
        // 10	14  OTROS
        // 11	X   EXONERADO
        

        switch($this->idFuenteFinanciamiento){
            case 1: return 1;
            case 3: return 2;
            case 6: return 3;
            case 4: return 4;
            case 11: return 5;
            case 12: return 6;
            case 13: return 7;
            case 7: return 8;
            case 8: return 9;
            case 14: return 10;
            default: return 10;
        }
    }

    public function getEstabOrigen()
    {
        $data = [
            'ipress_codigo' => null,
            'numero_ref' => null,
            'estado_ref' => null,
        ];
        if($this->DestinoAtencion->Codigo === 'R' || $this->DestinoAtencion->Codigo === 'C'){
            $estabCodigo = trim($this->DatosAdicionales->EstablecimientoOrigen->Codigo);
            $data['ipress_codigo'] = CTool::formatIpress($estabCodigo);
            $data['numero_ref'] = $this->DatosAdicionales->NroReferenciaOrigen;
        }
        return $data;
    }

    public function getEstabDestino()
    {
        $data = [
            'ipress_codigo' => null,
            'numero_ref' => null,
            'estado_ref' => null,
        ];
        if($this->DestinoAtencion->Codigo === 'R' || $this->DestinoAtencion->Codigo === 'C'){
            $estabCodigo = trim($this->DatosAdicionales->EstablecimientoDestino->Codigo);
            $data['ipress_codigo'] = CTool::formatIpress($estabCodigo);
            $data['numero_ref'] = $this->DatosAdicionales->NroReferenciaDestino;
        }
        return $data;
    }

    public function getEnfermedad()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            $data = (array) $this->AtencionCe->CitaMotivoJson;
            return $data;
        }else{
            throw new \Exception('Function getSignosVitales() not implemented for the service type '.$this->IdTipoServicio);
        }
    }

    public function getSignosVitales()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            if(!$this->TriajeCe->TriajeFecha) return null;
            return [
                'presion' => $this->TriajeCe->TriajePresion,
                'temp' => $this->TriajeCe->TriajeTemperatura,
                'pulso' => $this->TriajeCe->TriajePulso,
                'fr' => $this->TriajeCe->TriajeFrecRespiratoria,
                'fc' => $this->TriajeCe->TriajeFrecCardiaca,
                'sato2' => $this->TriajeCe->TriajeSaturacion,
                'peso' => $this->TriajeCe->TriajePeso,
                'talla' => $this->TriajeCe->TriajeTalla,
                'pab' => $this->TriajeCe->TriajePab,
                'imc' => $this->TriajeCe->Imc,
            ];
        }else{
            throw new \Exception('Function getSignosVitales() not implemented for the service type '.$this->IdTipoServicio);
        }
    }

    public function getExamenFisico()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            $data = (array) $this->AtencionCe->CitaExamenClinicoJson;
            return $data;
        }else{
            throw new \Exception('Function getExamenFisico() not implemented for the service type '.$this->IdTipoServicio);
        }
    }

    public function getAntecedentes()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            $data = $this->Paciente->DatosAdicionales;
            return [
                [ 'quirurgico' => $data->antecedQuirurgico ],
                [ 'alergico' => $data->antecedAlergico ],
                [ 'patologico' => $data->antecedPatologico ],
                [ 'familiar' => $data->antecedFamiliar ],
                [ 'obstetrico' => $data->antecedObstetrico ],
                [ 'otro' => $data->antecedentes ],
            ];
        }else{
            throw new \Exception('Function getSignosVitales() not implemented for the service type '.$this->IdTipoServicio);
        }
    }
}
