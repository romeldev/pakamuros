<?php

namespace Modules\SISPRO\Traits;

use App\Services\ConsultaReniec;
use App\Services\ReniecService;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\TipoReferencia;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Refcon\Models\Maestro\TipoDx;
use Modules\Refcon\Models\ReferenciaCita;
use Modules\Refcon\Models\ReferenciaDiagnostico;
use Modules\Refcon\Models\ReferenciaPaciente;
use Modules\Refcon\Models\ReferenciaResponsable;
use Modules\Refcon\Models\ReferenciaTratamiento;
use Modules\Refcon\Models\SolicitudCita;
use Modules\Refcon\Models\SolicitudDiagnostico;
use Modules\Refcon\Models\SolicitudPaciente;
use Modules\Refcon\Models\SolicitudResponsable;
use Modules\Refcon\Models\SolicitudTratamiento;

trait ReferenciaBuilder
{
    public function build($IdAtencion)
    {
        $this->IdAtencion = $IdAtencion;

        $ipressOrigen = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();
        $CodigoUpssOrigen = $this->atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA? '220000'
            : ($this->atencion->IdTipoServicio==TipoServicio::EMERGENCIA? '230000'
            : ($this->atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION? '240000': null));

        //$this->IdEstabOrigen = $estabOrigen->IdEstablecimiento;
        $this->CodigoIpressOrigen = $ipressOrigen? $ipressOrigen->CodigoSusalud : null;
        $this->CodigoUpssOrigen = $CodigoUpssOrigen;
        // $this->FechaHora = $this->Atencion->FechaHoraIngreso;
        $this->FechaHora = now();
        $this->CodigoTipoRegistro = "4"; // 4 = SIHCE  Externos
        $this->CodigoTipoAtencion = "R"; // 1 = Referencia, 2 = Contrareferencia
        $this->CodigoTipoEnvio = "R"; // 1 = Referencia, 2 = Contrareferencia
        

        /*if($this->Atencion->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            $this->IdServicioOrigen = '220000';
            $this->DescServicioOrigen = 'CONSULTA EXTERNA';
        }*/

        /*if($this->Atencion->DatosAdicionales->IdTipoReferenciaDestino === TipoReferencia::MINSA){
            $this->IdEstabDestino = $estabOrigen->IdEstablecimiento = $this->Atencion->DatosAdicionales->IdEstablecimientoDestino;
        }*/

        $this->buildCita();

        $this->buildPaciente();

        $this->buildResponsables();

        $this->buildDiagnosticos();

        $this->buildTratamientos();

        // dd(
        //     $this->Cita->toArray(),
        //     $this->Paciente->toArray(),
        //     $this->ResponsableReferencia->toArray(),
        //     $this->ResponsableEstab->toArray(),
        //     $this->ReferenciaDiagnosticos->toArray(),
        //     $this->ReferenciaTratamientos->toArray(),
        // );

        // dd('consultar atencion', $this->Atencion->toArray());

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


        //$referenciaCita = new ReferenciaCita();
        $solicitudCita = new SolicitudCita();
        $solicitudCita->ResumenAnamnesis = $anamnesis;
        $solicitudCita->ResumenExamenFisico = $examen;
        $solicitudCita->Temperatura = $atencionCe->TriajeTemperatura;
        $solicitudCita->Peso = $atencionCe->TriajePeso;
        $solicitudCita->Talla = $atencionCe->TriajeTalla? $atencionCe->TriajeTalla/100: null;
        $solicitudCita->Presion = $atencionCe->TriajePresion;
        $solicitudCita->FrecuenciaCardiaca = $atencionCe->TriajeFrecCardiaca;
        $solicitudCita->FrecuenciaRespiratoria = $atencionCe->TriajeFrecRespiratoria;
        
        $this->setRelation('SolicitudCita', $solicitudCita);
    }

    public function buildTratamientos()
    {
        /*$items = [];

        $this->Atencion->load([
            'RecetasFarm.Detalles.Item',
            'RecetasFarm.Detalles.Diagnostico',
        ]);

        // dd($this->Atencion->RecetasFarm->toArray());

        foreach($this->Atencion->RecetasFarm as $recetaFarm)
        {
            foreach($recetaFarm->Detalles as $detalle)
            {
                $tratamiento = new ReferenciaTratamiento([
                    'Codigo' => $detalle->Item->Codigo,
                    'Cantidad' => $detalle->CantidadPedida,
                    'Frecuencia' => $detalle->observaciones,
                    'Periodo' => null,
                    'IdUnidadTiempo' => null,
                    'CodigoDx' => trim($detalle->Diagnostico->codigoCIEsinPto),
                ]);

                $items[] = $tratamiento;
            }
        }

        $this->setRelation('ReferenciaTratamientos', collect($items));*/
        $recetas = $this->atencion->RecetasFarm;

        $detalles = $recetas->pluck('Detalles')->flatten()->where('Item.TipoProducto', 0)->values();

        $diagnosticos = $this->SolicitudDiagnosticos;

        $data = $detalles->map(function($detalle, $key) use($diagnosticos) {

            $codigoDx = trim($detalle->Diagnostico->codigoCIEsinPto);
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


        $this->setRelation('SolicitudTratamientos', $data);
    }

    public function buildDiagnosticos()
    {
        //$items = [];

        /*$this->Atencion->load([
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx'
        ]);*/

        $data = $this->Atencion->AtencionDiagnosticos->map(function($item, $key){
            $tipoDx = TipoDx::find($item->SubClasificacionDx->Codigo);
            return new SolicitudDiagnostico([
                'Codigo' => trim($item->Diagnostico->codigoCIEsinPto),
                'NumeroDx' => $key+1,
                'CodigoTipoDx' => $tipoDx? $tipoDx->Codigo : null,
            ]);
        });


        /*foreach($this->Atencion->AtencionDiagnosticos as $dx)
        {
            $CodTipoDx = $dx->SubClasificacionDx->Codigo;
            $IdTipoDx = $CodTipoDx=='D'? 1: ($CodTipoDx=='P'? 2: ($CodTipoDx=='R'? 3: null));

            $items[] = new SolicitudDiagnostico([
                'Codigo' => trim($item->Diagnostico->codigoCIEsinPto),
                'NumeroDx' => $key+1,
                'CodigoTipoDx' => $tipoDx? $tipoDx->Codigo : null,
            ]);
        }*/

        //$this->setRelation('ReferenciaDiagnosticos', collect($items));
        //dd($data);
        $this->setRelation('SolicitudDiagnosticos', $data);
    }

    public function buildResponsables()
    {
        $empleado = $this->Atencion->MedicoIngreso->Empleado;

        $attrs = [
            'IdEmpleado' => $empleado->IdEmpleado,
            'CodigoDocumento' => $empleado->TipoDocumento->CodigoRefcon,
            'NroDocumento' => trim($empleado->NroDocumento),
            'ApellidoPaterno' => $empleado->ApellidoPaterno,
            'ApellidoMaterno' => $empleado->ApellidoMaterno,
            'Nombres' => $empleado->Nombres,
            'CodigoProfesion' => $empleado->Medico->Especialidad->ProfesionRefcon->Codigo,
            'CodigoColegio' => $empleado->Medico->Especialidad->ProfesionRefcon->CodigoColegio,
            'CodigoSexo' => $empleado->IdTipoSexo==1? 'M' : ($empleado->IdTipoSexo==2? 'F': null),
            'FechaNacimiento' => $empleado->FechaNacimiento,    
        ];

        //$responsableReferencia = new ReferenciaResponsable($attrs);SolicitudResponsable
        $responsableReferencia = new SolicitudResponsable($attrs);
        $responsableReferencia->Tipo = SolicitudResponsable::TIPO_REFERENCIA;
        $this->setRelation('ResponsableReferencia', $responsableReferencia);

        $responsableEstab = new SolicitudResponsable($attrs);
        $responsableEstab->Tipo = SolicitudResponsable::TIPO_ESTABLECIMIENTO;
        $this->setRelation('ResponsableEstablecimiento', $responsableEstab);
    }

    public function buildPaciente()
    {
        $paciente = $this->Atencion->Paciente;
        //$filiacion = $this->Atencion->DatosAdicionales->SisFiliacion->idSiasis? $this->Atencion->DatosAdicionales->SisFiliacion: null;
        //$pacienteReniec =   $this->getPacienteReniec($paciente->NroDocumento);

        //$referenciaPaciente = new ReferenciaPaciente();
        $solicitudPaciente = new SolicitudPaciente();

        //$solicitudPaciente->IdReferencia = null;
        /*$solicitudPaciente->IdPaciente = $paciente->IdPaciente;
        $solicitudPaciente->IdTipoDocumento = $paciente->IdDocIdentidad;
        $solicitudPaciente->NroDocumento = $paciente->NroDocumento;
        $solicitudPaciente->NroHistoria = $paciente->NumeroHistoria;
        $solicitudPaciente->ApellidoMaterno = $paciente->ApellidoMaterno;
        $solicitudPaciente->ApellidoPaterno = $paciente->ApellidoPaterno;
        $solicitudPaciente->Nombres = $paciente->Nombres;
        $solicitudPaciente->IdTipoSexo = $paciente->IdTipoSexo;
        $solicitudPaciente->FechaNacimiento = $paciente->FechaNacimiento;
        $solicitudPaciente->Direccion = $paciente->DireccionDomicilio;

        $solicitudPaciente->IdDistritoActual = $paciente->DistritoDomicilio->IdDistrito;
        $solicitudPaciente->IdDistritoReniec = $pacienteReniec? $pacienteReniec->DistritoDomicilio->IdDistrito: null;
        $solicitudPaciente->Celular = $paciente->Telefono;

        $solicitudPaciente->IdSiaSis = $filiacion? $filiacion->idSiasis: null;
        $solicitudPaciente->IdFinanciador = $filiacion? 2: null;
        $solicitudPaciente->NroSeguro = $filiacion? $filiacion->NroAfiliacion: null;
        $solicitudPaciente->IdTipoSeguro = $filiacion? ($filiacion->Payload? $filiacion->Payload['TipoSeguro']: null) : null;
        $solicitudPaciente->FechaVencimiento = $filiacion? $filiacion->FechaCaducidad: null;*/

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
