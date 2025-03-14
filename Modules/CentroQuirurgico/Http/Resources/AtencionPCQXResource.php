<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\ArchivoClinico\Http\Resources\AtencionShowResource;
use Modules\CentroQuirurgico\Models\ReporteAnestesiologo;
use Modules\ConsultaExterna\Http\Resources\AtencionDiagnosticoResource;


class AtencionPCQXResource extends JsonResource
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
            // ATENCION
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'MedicoIngreso' => $this->MedicoIngreso->Empleado->ApellidosNombres,
            'IdEmpleadoMedicoIngreso' => $this->MedicoIngreso->Empleado->IdEmpleado,
            'Edad' => $this->EdadText,
            'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'TipoFinanciamiento' => $this->TipoFinanciamiento->Descripcion,
            'FuenteFinanciamiento' => $this->FuenteFinanciamiento->Descripcion,

            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,

            'IdTipoCondicionAlEstab' => $this->IdTipoCondicionALEstab? : Paciente::calCondEstab($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion),
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio ? : Paciente::calCondServ($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion, $this->IdServicioIngreso),

            'Diagnosticos' => AtencionDiagnosticoResource::collection($this->AtencionDiagnosticos),
            'RecetasFarm' =>  RecetaFarmResource::collection($this->RecetasFarm), //se agrego
         //   'ReporteAnestesiologo' =>  ReporteAnestesiologoResource::collection($this->ReporteAnestesiologo), //se agrego
            


            // PACIENTE
            'Paciente' => [
                'IdPaciente' => $this->Paciente->IdPaciente,
                'ApellidosNombres' => $this->Paciente->ApellidosNombres,
                'NumeroHistoria' => $this->Paciente->NumeroHistoria,
                'NumeroArchivo' => $this->Paciente->NumeroArchivo,
                'FechaNacimiento' => $this->Paciente->FechaNacimiento? $this->Paciente->FechaNacimiento->format('Y-m-d') : null,
                'Sexo' => $this->Paciente->Sexo->Descripcion,
                'Telefono' => $this->Paciente->Telefono,
            ],

            'Programacion' => new ProgramacionShowResource($this->ProgramacionCqx),
        ];
    }
}
