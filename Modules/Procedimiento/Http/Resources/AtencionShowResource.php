<?php

namespace Modules\Procedimiento\Http\Resources;

use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ConsultaExterna\Http\Resources\AtencionContrareferenciaResource;
use Modules\ConsultaExterna\Http\Resources\AtencionFuaResource;
use Modules\ConsultaExterna\Http\Resources\AtencionHisResource;
use Modules\ConsultaExterna\Http\Resources\AtencionReferenciaResource;
use Modules\ConsultaExterna\Http\Resources\EgresoResource;
use Modules\ConsultaExterna\Http\Resources\TriajeCeResource;
use Modules\Emergencia\Http\Resources\PacienteShowResource;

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
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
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

            'EdadText' => $this->EdadText,

            // FINANCIAMIENTO
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'IdFormaPago' => $this->IdFormaPago,
            'CodigoPrestacion' => $this->DatosAdicionales->FuaCodigoPrestacion ?? null,
            'IdSiaSis' => $this->DatosAdicionales->IdSiaSis,
            'CodigoEstablAdscripcion' => null,

            // REFERENCIA
            'IdTipoReferenciaOrigen' => $this->DatosAdicionales->IdTipoReferenciaOrigen,
            'NroReferenciaOrigen' => $this->DatosAdicionales->NroReferenciaOrigen,
            'IdEstablecimientoOrigen' => $this->DatosAdicionales->IdEstablecimientoOrigen,

            // Control
            'IdEspecialidad' => $this->IdEspecialidadMedico,
            'EsObservacionEmergencia' => $this->ServicioIngreso->EsObservacionEmergencia,
            'UsaFUA' => $this->ServicioIngreso->UsaFUA,
            'UsaGalenHos' => $this->ServicioIngreso->UsaGalenHos,
            'UsaModuloMaterno' => $this->ServicioIngreso->UsaModuloMaterno,//
            'RegistraCondicionMaterna' => $this->ServicioIngreso->RegistraCondicionMaterna,
            'TieneDatosAdicionales' => $this->DatosAdicionales->idAtencion != null,
            'CodigoPrestacionSISFUA' => $this->SisFua->FuaCodigoPrestacion ?? null,
            'CodigoPrestacionServicio' => $this->ServicioIngreso->CodigoPrestacional->FuaCodigoPrestacion ?? null,

            // RELACIONES
            'TipoServicio' => $this->TipoServicio->Descripcion,
            'TipoServicioAbreviatura' => $this->TipoServicio->Abreviatura,
            'Origen' => $this->origen->Descripcion,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'SincronizaLab'=>$this->ServicioIngreso->SincronizaLab,
            'MedicoIngreso' => needle($this->medicoIngreso->empleado)->ApellidosNombres,
            'Gravedad' => $this->gravedad->Descripcion,
            'EstablecimientoOrigen' => $this->DatosAdicionales->EstablecimientoOrigen->Nombre,
            'FuenteFinanciamiento' => $this->fuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $this->tipoFinanciamiento->Descripcion,
            'TipoReferenciaOrigen' => $this->DatosAdicionales->TipoReferenciaOrigen->Descripcion,
            'CodigoAsegurado' => $this->DatosAdicionales->SisFiliacion->CodigoAsegurado,

            'IdEspecialidadIngreso' => $this->ServicioIngreso->IdEspecialidad,

            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,


            'Paciente' => new PacienteShowResource($this->Paciente),

            'Triaje' => new TriajeCeResource($this->atencionCe),

            'IdFua' => $this->Fua->IdFua?? null,
            'IdEstadoFua' => $this->Fua->IdEstado?? null,

            'IdTipoCondicionAlEstab' => $this->IdTipoCondicionALEstab? : Paciente::calCondEstab($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion),
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio ? : Paciente::calCondServ($this->IdPaciente, $this->FechaHoraIngreso, $this->IdAtencion, $this->IdServicioIngreso),

            'IdReporteHistoriaCe' => $this->ReporteHistoriaCe->Firmado? $this->ReporteHistoriaCe->IdDoc: null,

            'Contrareferencia' => new AtencionContrareferenciaResource($this->Contrareferencia),
            'Referencia' => new AtencionReferenciaResource($this->Referencia),
            'Fua' => new AtencionFuaResource($this->Fua),

            'NroReferenciaOrigen' => $this->DatosAdicionales->NroReferenciaOrigen,
            'His' => new AtencionHisResource($this->HisAtencion),

            //'AtencionSolicitud' => new AtencionSolicitudResource($this->AtencionSolicitud),
            
        ];
    }

}
