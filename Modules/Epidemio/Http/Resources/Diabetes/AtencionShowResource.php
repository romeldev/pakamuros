<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Http\Resources\Json\JsonResource;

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
            'TiempoEnfermedad' => $this->tiempoEnfermedad(),
            'Paciente' => new PacienteShowResource($this->Paciente),
            'Triaje' => new TriajeCeResource($this->atencionCe),
        ];
    }

    public function tiempoEnfermedad(){
        $atencion = $this->Paciente->cuentaDetectoDiabetes();
        if(!$atencion) return [0, 0];
        $fecha = $atencion->FechaIngreso;
        $fecha = new \DateTime($fecha);
        $hoy = new \DateTime();
        $interval = $hoy->diff($fecha);
        // dd($interval, $atencion->FechaIngreso, $fecha, $hoy);
        return [$interval->y, $interval->m];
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
