<?php

namespace Modules\SISPRO\Traits;

use App\Models\Atencion;
use App\Services\ReniecService;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Common\Models\Empleado;
use Modules\Refcon\Models\Maestro\Financiador;
use Modules\Refcon\Models\Maestro\TipoDx;
use Modules\Refcon\Models\Solicitud;
use Modules\Refcon\Models\SolicitudCita;
use Modules\Refcon\Models\SolicitudDiagnostico;
use Modules\Refcon\Models\SolicitudPaciente;
use Modules\Refcon\Models\SolicitudProcedimiento;
use Modules\Refcon\Models\SolicitudResponsable;
use Modules\Refcon\Models\SolicitudTratamiento;

trait ReferenciaBuilder
{
    public function build($IdAtencion)
    {
        $this->IdAtencion = $IdAtencion;

        $ipressOrigen = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();
        /*$CodigoUpssOrigen = $this->atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA? '220000'
            : ($this->atencion->IdTipoServicio==TipoServicio::EMERGENCIA? '230100'
            : ($this->atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION? '240000': null));*/
        
        $IdTipoServicio =  $this->atencion->IdTipoServicio;
        $CodigoUpssOrigen = null;
        $TipoServicio = null;

        if($IdTipoServicio == TipoServicio::CONSULTA_EXTERNA){
            $CodigoUpssOrigen = '220000';
            $TipoServicio = Solicitud::CONSULTA_EXTERNA;
        }

        if($IdTipoServicio == TipoServicio::EMERGENCIA){
            $CodigoUpssOrigen = '230100';
            $TipoServicio = Solicitud::EMERGENCIA_HOSPI;
        }

         if($IdTipoServicio == TipoServicio::HOSPITALIZACION){
            $CodigoUpssOrigen = '240000';
            $TipoServicio = Solicitud::EMERGENCIA_HOSPI;
        }

        $this->TipoServicio = $TipoServicio;
        $this->CodigoUpssOrigen = $CodigoUpssOrigen;


        $this->CodigoIpressOrigen = $ipressOrigen? $ipressOrigen->CodigoSusalud : null;

        $this->FechaRegistro = now();
        $this->CodigoTipoRegistro = "4"; // 4 = SIHCE  Externos
        $this->CodigoTipoAtencion = "R"; // 1 = Referencia, 2 = Contrareferencia
        $this->CodigoTipoEnvio = "R"; // 1 = Referencia, 2 = Contrareferencia
        

        $this->buildCita();

        $this->buildPaciente();

        $this->buildResponsable('ResponsableSolicitud', 
                                SolicitudResponsable::TIPO_REFERENCIA);

        $this->buildResponsable('ResponsableEstablecimiento', 
                                SolicitudResponsable::TIPO_ESTABLECIMIENTO);

        $this->buildDiagnosticos();

        $this->buildTratamientos();

        $this->buildProcedimientos();


        return $this;
    }

    public function buildCita()
    {
        // dd($this->Atencion->AtencionCe->toArray());
        $atencionCe = $this->Atencion->AtencionCe;
        $citaMotivo = (array) $atencionCe->CitaMotivoJson;
        $examenClinico = (array) $atencionCe->CitaExamenClinicoJson;

        $motivoConsulta = $citaMotivo['MotivoConsulta']?? null;
        $tiempoEnfermedad = $citaMotivo['TiempoEnfermedad']?? null;
        $relato = $citaMotivo['Relato']?? null;

        $anamnesis = '';
        if(trim($tiempoEnfermedad)!=='') $anamnesis .= "TIEMPO DE ENFERMEDAD: $tiempoEnfermedad.\n";
        if(trim($motivoConsulta)!=='') $anamnesis .= "MOTIVO DE CONSULTA: $motivoConsulta.\n";
        if(trim($relato)!=='') $anamnesis .= "RELATO: $tiempoEnfermedad.";

        $examen = '';
        foreach(array_keys($examenClinico) as $key){
            if(trim($examenClinico[$key])!==""){
                $examen .= $key.": ".trim($examenClinico[$key]).".\n";
            }
        }
        $examen = trim($examen);

        $solicitudCita = new SolicitudCita();
        $solicitudCita->ResumenAnamnesis = $anamnesis;
        $solicitudCita->ResumenExamenFisico = $examen;
        $solicitudCita->Temperatura = $atencionCe->TriajeTemperatura;
        $solicitudCita->Peso = $atencionCe->TriajePeso;
        $solicitudCita->Talla = $atencionCe->TriajeTalla? $atencionCe->TriajeTalla/100: null;
        $solicitudCita->Presion = $atencionCe->TriajePresion;
        $solicitudCita->FrecuenciaCardiaca = $atencionCe->TriajeFrecCardiaca;
        $solicitudCita->FrecuenciaRespiratoria = $atencionCe->TriajeFrecRespiratoria;

        $solicitudCita->IdSiaSis = $this->atencion->DatosAdicionales->SisFiliacion->idSiasis;
        $solicitudCita->CodigoFinanciador = Financiador::SIS;
        $solicitudCita->CodigoSeguro = (string) (int) $this->atencion->DatosAdicionales->SisFiliacion->IdTipoSeguro;
        $solicitudCita->NroSeguro = $this->atencion->DatosAdicionales->SisFiliacion->NroAfiliacion;
        $solicitudCita->FechaVenceSeguro = $this->atencion->DatosAdicionales->SisFiliacion->FechaCaducidad;
        
        $this->setRelation('SolicitudCita', $solicitudCita);
    }

    public function buildTratamientos()
    {

        $recetas = $this->atencion->RecetasFarm;

        $detalles = $recetas->pluck('Detalles')->flatten()->where('Item.TipoProducto', 0)->values();

        // Consolidar por producto y diagnostico
        $detalles = $detalles
            ->groupBy(fn($d) => $d->idItem . '_' . $d->idDiagnostico)
            ->map(function($group) {
                $first = $group->first();
                $first->CantidadPedida = $group->sum('CantidadPedida');
                return $first;
            })->values();

        $diagnosticos = $this->SolicitudDiagnosticos;

        $data = $detalles->map(function($detalle, $key) use($diagnosticos) {

            $codigoDx = trim($detalle->Diagnostico->CodigoHis);
            $solicitudDx = $diagnosticos->where('Codigo', $codigoDx)->first();
            $numeroDx = $solicitudDx? $solicitudDx->NumeroDx : null;

            return new SolicitudTratamiento([
                'Numero' => ($key+1),
                'Codigo' => $detalle->Item->Codigo,
                'Cantidad' => $detalle->CantidadPedida,
                // 'Frecuencia' => $detalle->Frecuencia,
                'Periodo' => null,
                'CodigoUnidad' => null,
                'CodigoDx' => $codigoDx,
                'NumeroDx' => $numeroDx,
            ]);
        });
        //dd($data->toArray());

        $this->setRelation('SolicitudTratamientos', $data);

        //dd($this->SolicitudTratamientos);
    }

    public function buildDiagnosticos()
    {   
        $diagnosticos = $this->atencion->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA ?  $this->Atencion->AtencionDiagnosticos : $this->atencion->Evoluciones->pluck('EvolucionDiagnosticos')->flatten();

        $data = $diagnosticos->unique('IdDiagnostico')->values()->map(function($item, $key){
            $tipoDx = TipoDx::find($item->SubClasificacionDx->Codigo);
            return new SolicitudDiagnostico([
                'Codigo' => trim($item->Diagnostico->CodigoHis),
                'NumeroDx' => $key+1,
                'CodigoTipoDx' => $tipoDx? $tipoDx->Codigo : null,
            ]);
        });

        $this->setRelation('SolicitudDiagnosticos', $data);
    }

    public function buildResponsable($relation, $tipo)
    {   
        if($tipo == SolicitudResponsable::TIPO_ESTABLECIMIENTO){
            $empleado = Empleado::where('NroDocumento', param('REFCON.RESPONSABLE_ESTAB_REF'))->first() 
                                    ?? $this->Atencion->MedicoIngreso->Empleado;

        }else $empleado = $this->Atencion->MedicoIngreso->Empleado;
        
        $attrs = [
            'IdEmpleado' => $empleado->IdEmpleado,
            'CodigoDocumento' => $empleado->TipoDocumento->CodigoRefcon,
            'NroDocumento' => trim($empleado->NroDocumento),
            'ApellidoPaterno' => $empleado->ApellidoPaterno,
            'ApellidoMaterno' => $empleado->ApellidoMaterno,
            'Nombres' => $empleado->Nombres,
            'CodigoProfesion' => $empleado->TipoEmpleado->ProfesionRefcon->Codigo, //$empleado->Medico->Especialidad->ProfesionRefcon->Codigo,
            'CodigoColegio' => $empleado->TipoEmpleado->ProfesionRefcon->CodigoColegio, //$empleado->Medico->Especialidad->ProfesionRefcon->CodigoColegio,
            'CodigoSexo' => $empleado->IdTipoSexo==1? 'M' : ($empleado->IdTipoSexo==2? 'F': null),
            'FechaNacimiento' => $empleado->FechaNacimiento,    
        ];

        $responsableReferencia = new SolicitudResponsable($attrs);
        $responsableReferencia->Tipo = $tipo;
        $this->setRelation($relation, $responsableReferencia);
    }

    public function buildPaciente()
    {
        $paciente = $this->Atencion->Paciente;

        $solicitudPaciente = new SolicitudPaciente();

        $solicitudPaciente->IdPaciente = $paciente->IdPaciente;
        $solicitudPaciente->CodigoDocumento = $paciente->DocIdentidad->CodigoRefcon;
        $solicitudPaciente->NroDocumento = $paciente->NroDocumento;
        $solicitudPaciente->NroHistoria = $paciente->NroHistoriaClinica;
        $solicitudPaciente->ApellidoMaterno = $paciente->ApellidoMaterno;
        $solicitudPaciente->ApellidoPaterno = $paciente->ApellidoPaterno;
        $solicitudPaciente->Nombres = $paciente->Nombres;
        $solicitudPaciente->CodigoSexo = $paciente->IdTipoSexo==1? 'M' : ($paciente->IdTipoSexo==2? 'F': null);
        $solicitudPaciente->FechaNacimiento = $paciente->FechaNacimiento;
        $solicitudPaciente->Direccion = $paciente->DireccionDomicilio;
        $solicitudPaciente->UbigeoActual = $paciente->DistritoDomicilio->CodigoReniec;
        $solicitudPaciente->UbigeoReniec = $paciente->DistritoProcedencia->CodigoReniec;
        $solicitudPaciente->Celular = $paciente->Telefono;
        $this->setRelation('SolicitudPaciente', $solicitudPaciente);
    }

    public function buildProcedimientos()
    {   
        $recetas = $this->atencion->recetasServ()
                        ->whereHas('PuntoCarga', function ($q) {
                            $q->whereIn('TipoPunto', ['I', 'L', 'P']);
                        })
                        ->get();
        $detalles = $recetas->pluck('Detalles')->flatten()->values();
        $data = $detalles->map(function($item, $key){
            return new SolicitudProcedimiento([
                'Codigo' => $item->Item->Codigo,
                'Grupo' => $item->Receta->PuntoCarga->TipoPunto,
            ]);
        });
        

        $this->setRelation('SolicitudProcedimientos',$data);
    }

    public function getPacienteReniec($NroDocumento)
    {
        try {
            $data = app(ReniecService::class)->search($NroDocumento);
            if($data['success']===false) return null;
            return Paciente::fillFromReniec($data['data']);
        } catch (\Exception $th) {
            return null;
        }

    }
}
