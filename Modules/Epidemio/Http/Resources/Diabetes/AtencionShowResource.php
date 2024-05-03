<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\AtencionFileResource;
use Modules\Common\Http\Resources\EstanciaResource;
use Modules\Common\Http\Resources\InterconsultaOldShowResource;
use Modules\Common\Http\Resources\InterconsultaShowResource;

use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Common\Http\Resources\RecetaServResource;
use Modules\Common\Http\Resources\SolicitudProcedimientoResource;
use Modules\ConsultaExterna\Http\Resources\AtencionDiagnosticoResource;
use Modules\ConsultaExterna\Http\Resources\AtencionProcedimientoResource;
use Modules\ConsultaExterna\Http\Resources\ConsultaResource;
use Modules\ConsultaExterna\Http\Resources\EgresoResource;
use Modules\ConsultaExterna\Http\Resources\TriajeCeResource;
use Modules\Rehabilitacion\Http\Resources\OrdenTerapiaResource;

class AtencionShowResource extends JsonResource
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
            'IdPaciente' => $this->IdPaciente,
            'IdCuenta' => $this->IdCuenta,
            'Paciente' => new PacienteShowResource($this->Paciente),
            'Triaje' => new TriajeCeResource($this->atencionCe),
        ];
    }
    // public function toArray($request)
    // {
    //     $ServicioActual = $this->EstanciaActual->Servicio ?? $this->ServicioIngreso;
    //     return [
    //         'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
    //         'EstadoCuentaColor' => $this->Cuenta->Estado->Color,

    //         'Paciente' => new PacienteShowResource($this->Paciente),

    //         'Diagnosticos' => AtencionDiagnosticoResource::collection($this->AtencionDiagnosticos),

    //         'RecetasFarm' =>  RecetaFarmResource::collection($this->RecetasFarm),

    //         'RecetasServ' =>  RecetaServResource::collection($this->RecetasServ),

    //         'Interconsultas' => InterconsultaShowResource::collection($this->AtencionInterconsultas),
    //         'InterconsultasOld' => InterconsultaOldShowResource::collection($this->solicitudesEspecialidades),
    //         'Files'             => AtencionFileResource::collection($this->files),

    //         'Egreso' => new EgresoResource($this),

    //         'SolicitudesProcedimientos' => SolicitudProcedimientoResource::collection($this->SolicitudesProcedimientos),

    //         'Triaje' => new TriajeCeResource($this->atencionCe),

    //         'OrdenesTerapias' => OrdenTerapiaResource::collection($this->OrdenesTerapias),

    //         'Procedimientos' => AtencionProcedimientoResource::collection($this->Procedimientos),

    //         'Consulta' => new ConsultaResource($this),

    //         'IdFua' => $this->Fua->IdFua ?? null,

    //         //ESTANCIA ACTUAL
    //         'EstanciaActual' => new EstanciaResource($this->EstanciaActual),
    //         //DATOS ACTUALES
    //         'DatosActuales' => [
    //             'IdServicio' => $ServicioActual->IdServicio,
    //             'Servicio' => $ServicioActual->Nombre,
    //             'IdTipoServicio' => $ServicioActual->IdTipoServicio,
    //             'TipoServicio' => $ServicioActual->TipoServicio->Descripcion,
    //             'TipoServicioAbreviatura' => $ServicioActual->TipoServicio->Abreviatura,
    //         ],
    //         'CuentaInfo' => $this->InfoText,
    //     ];
    // }
}
