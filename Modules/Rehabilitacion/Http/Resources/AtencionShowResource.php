<?php

namespace Modules\Rehabilitacion\Http\Resources;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ConsultaExterna\Http\Resources\EgresoResource;
use Modules\ConsultaExterna\Http\Resources\AtencionDiagnosticoResource;
use Modules\ConsultaExterna\Http\Resources\AtencionFuaResource;
use Modules\ConsultaExterna\Http\Resources\AtencionHisResource;
use Modules\ConsultaExterna\Http\Resources\AtencionHistoriaCeResource;
use Modules\ConsultaExterna\Http\Resources\AtencionProcedimientoResource;
use Modules\ConsultaExterna\Http\Resources\ConsultaResource;
use Modules\Emergencia\Http\Resources\PacienteShowResource;
use Modules\His\Http\Resources\OtraActividadResource;

class AtencionShowResource extends JsonResource
{
    public function toArray($request)
    {   
        // Obtener las sesiones a través de la relación completa
        $progreso = 0;

        if ($this->IdOrdenTerapia) {
            // Convertir a formato ISO 8601 para SQL Server
            $fechaActual = $this->FechaIngreso->format('Y-m-d\TH:i:s.v');
            
            $atencionesAnteriores = Atencion::where('IdOrdenTerapia', $this->IdOrdenTerapia)
                ->where('FechaIngreso', '<', $fechaActual)
                ->orderBy('FechaIngreso', 'asc')
                ->with(['procedimientos' => function ($q) {
                    $q->orderBy('IdAtencionProcedimiento'); // para asegurar el primero
                }])
                ->get();

            foreach ($atencionesAnteriores as $atencion) {
                $primerProcedimiento = $atencion->procedimientos->first();
                if ($primerProcedimiento) {
                    $progreso += $primerProcedimiento->CantidadEjecutada ?? 0;
                }
            }

            $sesionActual = Atencion::where('IdOrdenTerapia', $this->IdOrdenTerapia)
                ->where('FechaIngreso', '<=', $fechaActual)
                ->count();
        }
        return [
            'IdAtencion' => $this->IdAtencion,
            'IdPaciente' => $this->IdPaciente,
            'IdCuenta' => $this->IdCuenta,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdEstado' => $this->idEstadoAtencion,
            'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            'IdPuntoCargaSI' => $this->ServicioIngreso->PuntoCarga->IdPuntoCarga,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'FechaHoraEgreso' => $this->FechaHoraEgreso,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'Edad' => $this->Edad,
            'IdTipoEdad' => $this->IdTipoEdad,
            'IdCamaIngreso' => $this->IdCamaIngreso,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'RecienNacido' => $this->DatosAdicionales->RecienNacido,
            'NombreAcompaniante' => $this->DatosAdicionales->NombreAcompaniante,
            'EdadText' => $this->EdadText,
            'TieneAlta' => $this->TieneAlta,

            // FINANCIAMIENTO
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'IdFormaPago' => $this->IdFormaPago,
            'CodigoPrestacion' => $this->DatosAdicionales->FuaCodigoPrestacion,
            'IdSiaSis' => $this->DatosAdicionales->IdSiaSis,
            'CodigoEstablAdscripcion' => null,
            'SesionActual' => $sesionActual,
            // Asignar los valores
            'Progreso' => $progreso + 1,
            // Control
            'IdEspecialidad' => $this->IdEspecialidadMedico,

            // RELACIONES
            'TipoServicio' => $this->TipoServicio->Descripcion,
            'Origen' => $this->origen->Descripcion,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'MedicoIngreso' => needle($this->medicoIngreso->empleado)->ApellidosNombres,
            'FuenteFinanciamiento' => $this->fuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $this->tipoFinanciamiento->Descripcion,
            'CodigoAsegurado' => $this->DatosAdicionales->SisFiliacion->CodigoAsegurado,
            'IdFua' => $this->Fua->IdFua?? null,
            'RegistraCondicionMaterna' => $this->ServicioIngreso->RegistraCondicionMaterna,
            'IdEstadoFua' => $this->Fua->IdEstado?? null,
            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,
            'Fua' => new AtencionFuaResource($this->Fua),
            'IdOrdenTerapia' => $this->IdOrdenTerapia ?? null,
            'IdCuentaAsociada' => $this->ordenTerapia->atencion->IdAtencion ?? null,

            'Paciente' => new PacienteShowResource($this->Paciente),
            'IdTipoCondicionAlEstab' => $this->IdTipoCondicionALEstab? : Paciente::calCondEstab($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion),
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio ? : Paciente::calCondServ($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion, $this->IdServicioIngreso),
            'Egreso' => new EgresoResource($this),
            'Diagnosticos' => AtencionDiagnosticoResource::collection($this->AtencionDiagnosticos),
            'Procedimientos' => AtencionProcedimientoResource::collection($this->Procedimientos),

            //OTRAS ACTIVIDADES HIS
            'OtrasActividades' => OtraActividadResource::collection($this->OtrasActividades),
            'HisProgramas'=> $this->ServicioIngreso->HisProgramas,

            //para firma
            'IdReporteTopico' => $this->ReporteTopico->Firmado? $this->ReporteTopico->IdDoc: null,
            // 'ReporteTopico' => new ReporteTopicoResource($this),
            'Consulta' => new ConsultaResource($this),
            'His' => new AtencionHisResource($this->HisAtencion),
        ];
    }
}
