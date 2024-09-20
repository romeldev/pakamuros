<?php

namespace Modules\Center\Http\Resources\Json;

use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Resources\Json\JsonResource;

class TramaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'atencion' => new AtencionResource($this),
            'paciente' => new PacienteResource($this->Paciente),
            'responsable' => new ResponsableResource($this->getResponsable()),
            'diagnosticos' => DiagnosticoResource::collection($this->getDiagnosticos()),
            'medicamentos' => MedicamentoResource::collection($this->getMedicamentos()),
            'procedimientos' => ProcedimientoResource::collection($this->getProcedimientos()),
            'solicitudes' => SolicitudResource::collection($this->getSolicitudes()),
            'interconsultas' => InterconsultaResource::collection($this->getInterconsultas()),
        ];
    }

    public function getResponsable()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            return $this->MedicoIngreso->Empleado;
        }else{
            throw new \Exception('Function getResponsable() not implemented for the service type '.$this->IdTipoServicio);
        }
    }

    public function getDiagnosticos()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            return $this->AtencionDiagnosticos;
        }else{
            throw new \Exception('Function getDiagnosticos() not implemented for the service type '.$this->IdTipoServicio);
        }
    }

    public function getMedicamentos()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            return $this->RecetasFarm->pluck('Detalles')->flatten();
        }else{
            throw new \Exception('Function getMedicamentos() not implemented for the service type '.$this->IdTipoServicio);
        }
    }

    public function getProcedimientos()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            return $this->Procedimientos;
        }else{
            throw new \Exception('Function getProcedimientos() not implemented for the service type '.$this->IdTipoServicio);
        }
    }

    public function getSolicitudes()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            return $this->RecetasServ->pluck('Detalles')->flatten();
        }else{
            throw new \Exception('Function getSolicitudes() not implemented for the service type '.$this->IdTipoServicio);
        }
    }

    public function getInterconsultas()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            return $this->AtencionInterconsultas;
        }else{
            throw new \Exception('Function getInterconsultas() not implemented for the service type '.$this->IdTipoServicio);
        }
    }

    // deprecated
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
    
    // deprecated
    public function getAntecedentes()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            $data = $this->Paciente->DatosAdicionales;
            return [
                [ 'codigo' => 'quirurgico', 'descripcion' => $data->antecedQuirurgico ],
                [ 'codigo' => 'alergico', 'descripcion' => $data->antecedAlergico ],
                [ 'codigo' => 'patologico', 'descripcion' => $data->antecedPatologico ],
                [ 'codigo' => 'familiar', 'descripcion' => $data->antecedFamiliar ],
                [ 'codigo' => 'obstetrico', 'descripcion' => $data->antecedObstetrico ],
                [ 'codigo' => 'otro', 'descripcion' => $data->antecedentes ],
            ];
        }else{
            throw new \Exception('Function getSignosVitales() not implemented for the service type '.$this->IdTipoServicio);
        }
    }

    // deprecated
    public function getExamenFisico()
    {
        if($this->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            $examen = (array) $this->AtencionCe->CitaExamenClinicoJson;
            $data = [];

            if( $value = trim($examen['General']?? null) ){
                $data[] = [ 'codigo' => 'general', 'descripcion' => $value ];
            }
            if( $value = trim($examen['Cardiovascular']?? null) ){
                $data[] = [ 'codigo' => 'cardiovascular', 'descripcion' => $value ];
            }
            if( $value = trim($examen['Neurologico']?? null) ){
                $data[] = [ 'codigo' => 'neurologico', 'descripcion' => $value ];
            }
            if( $value = trim($examen['Locomotor']?? null) ){
                $data[] = [ 'codigo' => 'locomotor', 'descripcion' => $value ];
            }
            if( $value = trim($examen['Respiratorio']?? null) ){
                $data[] = [ 'codigo' => 'respiratorio', 'descripcion' => $value ];
            }
            if( $value = trim($examen['Abdomen']?? null) ){
                $data[] = [ 'codigo' => 'abdomen', 'descripcion' => $value ];
            }
            if( $value = trim($examen['Genitourinario']?? null) ){
                $data[] = [ 'codigo' => 'genitourinario', 'descripcion' => $value ];
            }
            if( $value = trim($examen['Otros']?? null) ){
                $data[] = [ 'codigo' => 'otros', 'descripcion' => $value ];
            }

            return $data;
        }else{
            throw new \Exception('Function getSignosVitales() not implemented for the service type '.$this->IdTipoServicio);
        }
    }

}
