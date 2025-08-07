<?php

namespace Modules\AnatoPatologia\Http\Resources;

use App\SIGH\Models\Maestra\OrigenAtencion;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ConsultaExterna\Http\Resources\AtencionFuaResource;

class AtencionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $ultimaEstancia = $this->Estancias->sortByDesc('Secuencia')->first();

        return [
            'IdAtencion' => $this->IdAtencion,

            'RecetasPuntosCarga' => $this->recetasServ->map(function ($receta) {
                return [
                    'IdPuntoCarga' => $receta->IdPuntoCarga,
                    'DescripcionPuntoCarga' => $receta->puntoCarga->Descripcion ?? null,
                ];
            }),
            'ProductosDeRecetas' => $this->recetasServ
                ->where('IdPuntoCarga', 3) // Filtrar recetas con IdPuntoCarga = 3
                ->flatMap(function ($receta) {
                    return $receta->detalles->map(function ($detalle) {
                        return [
                            'IdProducto' => $detalle->item->IdProducto ?? null,
                            'NombreProducto' => $detalle->item->Nombre ?? null,
                        ];
                    });
                }),
            
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdPaciente' => $this->IdPaciente,
            'Paciente' => $this->Paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'NroDocumento' => $this->Paciente->NroDocumento,
            'FechaNacimiento' => $this->Paciente->FechaNacimiento,
            'FechaNac' => Carbon::parse($this->Paciente->FechaNacimiento)->format('d/m/Y'),
            'TipoPaciente' => now()->diffInYears($this->Paciente->FechaNacimiento) >= 15 ? 'Adulto' : 'Pediátrico',
            'FechaIngreso' => $this->FechaIngreso,
            'FechaEgreso' => $this->FechaEgreso,

            'IdServicioActual' => $this->IdServicioEgreso,
            'EsAnatomiaPatologica' => $this->servicioIngreso->EsAnatomiaPatologica ?? null,
            'EsOrigenReferencia' => $this->IdOrigenAtencion == OrigenAtencion::CONSULTA_EXTERNA_REFERENCIA,
            'IdEspecialidadActual' => $this->ServicioEgreso->IdEspecialidad,
            'ServicioActual' => $this->ServicioEgreso->Nombre ?? $this->servicioIngreso->Nombre,
            'MedicoIngreso' => $this->MedicoIngreso->Empleado->ApellidosNombres,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'EstadoHis' =>  $this->HisAtencion->Estado,

            'TipoNumeracion' => $this->Paciente->TipoNumeracion->Descripcion,
            'Plan' => $this->FuenteFinanciamiento->Descripcion,
            'LlegoAlServicio' => ($this->servicioIngreso->EsAnatomiaPatologica ?? false)
                ? ($this->FechaEgreso !== null) // Cambia por tu propiedad real de fecha de egreso
                : $this->estanciaActual->LlegoAlServicio,
            'IdEstanciaActual' => $this->estanciaActual->IdEstanciaHospitalaria,

            // CALCULADOS
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'IdEstado' => $this->idEstadoAtencion,
            'Estado' => $this->Estado->Descripcion,
            'EstadoColor' => $this->Estado->Color,
            // RELACIONES
            'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,

            'Estancias' => $this->Estancias->map(function($estancia) {
                return [
                    'IdEstancia' => $estancia->IdEstanciaHospitalaria,
                    'Servicio' => $estancia->Servicio->Nombre,
                ];
            }),

            'IdUsuarioCrea' => $this->Cuenta->IdUsuarioCrea,
            'IdUsuarioModifica' => $this->Cuenta->IdUsuarioModifica,
            // 'UsuarioCrea' => $this->Cuenta->UsuarioCrea->ApellidosNombres,
            // 'UsuarioModifica' => $this->Cuenta->UsuarioModifica->Usuario,

            'TieneAlta' => $this->TieneAlta,
            'IdFua' => $this->Fua->IdFua?? null,
            'IdEstadoFua' => $this->Fua->IdEstado?? null,
            'Fua' => new AtencionFuaResource($this->Fua),
        ];
    }
}
