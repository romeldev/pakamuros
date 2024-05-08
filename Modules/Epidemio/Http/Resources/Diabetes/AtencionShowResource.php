<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;

use App\SIGH\Models\Common\Atencion;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;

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
            'Paciente' => new PacienteShowResource($this->EpiPaciente),
            'Triaje' => new TriajeCeResource($this->atencionCe),
            //calculados
            'TiempoEnfermedad' => $this->tiempoEnfermedad(),
            'CEPorDiabetes12Meses' => $this->EpiPaciente->cePorDiabetes12Meses->count(),
            'HospPorDiabetes12Meses' => $this->EpiPaciente->hospPorDiabetes12Meses->count(),
            'Laboratorio' => $this->laboratorio(),
        ];
    }

    public function tiempoEnfermedad()
    {
        $atencion = $this->EpiPaciente->cuentaDetectoDiabetes;
        if (!$atencion) return [null, null];
        $fecha = $atencion->FechaIngreso;
        $hoy = Carbon::now();
        $interval = $fecha->diff($hoy);
        return [$interval->y, $interval->m];
    }

    public function laboratorio(): array
    {
        $values = [];
        $recetasLab = $this->RecetasServ->where('IdPuntoCarga', 2);
        $recetasLab->load('OrdenLab.Examenes.Pruebas');
        foreach ($recetasLab as $value) {
            $ordenLab = $value->OrdenLab;
            if (!$ordenLab)  continue;
            foreach ($ordenLab->Examenes as $examen) {
                foreach ($examen->Pruebas as $prueba) {
                    dd($prueba->toArray());
                }
            }
        }
        return $values;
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
