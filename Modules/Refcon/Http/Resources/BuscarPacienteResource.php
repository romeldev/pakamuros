<?php

namespace Modules\Refcon\Http\Resources;

use App\Services\ConsultaReniec;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Sexo;
use Illuminate\Http\Resources\Json\JsonResource;

class BuscarPacienteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $pacienteReniec =   $this->getPacienteReniec();

        return [
            'IdPaciente' => $this->IdPaciente,
            'IdTipoDocumento' => $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'NroHistoria' => $this->NumeroHistoria,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'Nombres' => $this->Nombres,
            'IdTipoSexo' => $this->IdTipoSexo,
            'FechaNacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d'): null,
            'NroHis' => null,
            'Direccion' => $this->DireccionDomicilio,
            'Celular' => $this->Telefono,
            
            'IdDistritoActual' => $this->DistritoDomicilio->IdDistrito,
            'DescDistritoActual' => $this->DistritoDomicilio->Descripcion,

            'IdDistritoReniec' => $pacienteReniec? $pacienteReniec->DistritoDomicilio->IdDistrito: null,
            'DescDistritoReniec' => $pacienteReniec? $pacienteReniec->DistritoDomicilio->Descripcion: null,
        ];
    }

    public function getPacienteReniec()
    {
        if($this->IdDocIdentidad==DocIdentidad::DNI){
            $consultaReniec = new ConsultaReniec();
            $data = $consultaReniec->consultaDocumento($this->NroDocumento);
            if($data['success']===false) return null;
            return Paciente::fillFromReniec($data['data']);
        }else {
            return null;
        }
    }
}
