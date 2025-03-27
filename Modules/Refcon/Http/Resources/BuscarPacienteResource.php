<?php

namespace Modules\Refcon\Http\Resources;

use App\Services\ReniecService;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\DocIdentidad;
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
        // $pacienteReniec =   $this->getPacienteReniec();
        return [
            'IdPaciente' => $this->IdPaciente,
            'CodigoDocumento' => (string) $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'NroHistoria' => $this->NumeroHistoria,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'Nombres' => $this->Nombres,
            'CodigoSexo' => $this->IdTipoSexo==1? 'M': ($this->IdTipoSexo==2? 'F': null),
            'FechaNacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d'): null,
            'Direccion' => $this->DireccionDomicilio,
            'Celular' => $this->Telefono,
            'UbigeoActual' => $this->DistritoDomicilio->CodigoReniec,
            'UbigeoReniec' => $this->DistritoProcedencia->CodigoReniec,
            'UbigeoActualDescripcion' => $this->DistritoDomicilio->Nombre,
            'UbigeoReniecDescripcion' => $this->DistritoProcedencia->Nombre,

            // 'UbigeoActual' => $this->DistritoDomicilio->CodigoReniec,
            // 'UbigeoReniec' => $pacienteReniec? $pacienteReniec->DistritoDomicilio->CodigoReniec: null,
            // 'UbigeoActualDescripcion' => $this->DistritoActual->Descripcion,
            // 'UbigeoReniecDescripcion' => $this->DistritoReniec->Descripcion,
        ];
    }

    public function getPacienteReniec()
    {
        if($this->IdDocIdentidad==DocIdentidad::DNI){
            $data = app(ReniecService::class)->search($this->NroDocumento);
            if($data['success']===false) return null;
            return Paciente::fillFromReniec($data['data']);
        }else {
            return null;
        }
    }
}
