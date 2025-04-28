<?php

namespace Modules\SISPRO\Traits;

use App\Services\ConsultaReniec;
use App\Services\ReniecService;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\TipoReferencia;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Refcon\Models\ReferenciaCita;
use Modules\Refcon\Models\ReferenciaDiagnostico;
use Modules\Refcon\Models\ReferenciaPaciente;
use Modules\Refcon\Models\ReferenciaResponsable;
use Modules\Refcon\Models\ReferenciaTratamiento;
use Modules\Refcon\Models\SolicitudCita;

trait ReferenciaBuilder
{
    public function build($IdAtencion)
    {
        $this->IdAtencion = $IdAtencion;

        $estabOrigen = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();
        $this->IdEstabOrigen = $estabOrigen->IdEstablecimiento;
        // $this->FechaHora = $this->Atencion->FechaHoraIngreso;
        $this->FechaHora = now();
        $this->IdTipoRegistro = 4; // 4 = SIHCE  Externos
        $this->IdTipoAtencion = 1; // 1 = Referencia, 2 = Contrareferencia
        $this->IdTipoEnvio = 1; // 1 = Referencia, 2 = Contrareferencia

        if($this->Atencion->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            $this->IdServicioOrigen = '220000';
            $this->DescServicioOrigen = 'CONSULTA EXTERNA';
        }

        if($this->Atencion->DatosAdicionales->IdTipoReferenciaDestino === TipoReferencia::MINSA){
            $this->IdEstabDestino = $estabOrigen->IdEstablecimiento = $this->Atencion->DatosAdicionales->IdEstablecimientoDestino;
        }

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
        $items = [];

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

        $this->setRelation('ReferenciaTratamientos', collect($items));
    }

    public function buildDiagnosticos()
    {
        $items = [];

        $this->Atencion->load([
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx'
        ]);

        foreach($this->Atencion->AtencionDiagnosticos as $dx)
        {
            $CodTipoDx = $dx->SubClasificacionDx->Codigo;
            $IdTipoDx = $CodTipoDx=='D'? 1: ($CodTipoDx=='P'? 2: ($CodTipoDx=='R'? 3: null));

            $items[] = new ReferenciaDiagnostico([
                'Codigo' => trim($dx->Diagnostico->codigoCIEsinPto),
                'IdTipoDx' => $IdTipoDx,
            ]);
        }

        $this->setRelation('ReferenciaDiagnosticos', collect($items));
    }

    public function buildResponsables()
    {
        $empleado = $this->Atencion->MedicoIngreso->Empleado;

        $attrs = [
            'IdEmpleado' => $empleado->IdEmpleado,
            'IdTipoDocumento' => $empleado->idTipoDocumento,
            'NroDocumento' => $empleado->NroDocumento,
            'ApellidoPaterno' => $empleado->ApellidoPaterno,
            'ApellidoMaterno' => $empleado->ApellidoMaterno,
            'Nombres' => $empleado->Nombres,
            'IdTipoSexo' => $empleado->IdTipoSexo,
            'FechaNacimiento' => $empleado->FechaNacimiento,
            'IdProfesion' => $empleado->Medico->Especialidad->IdEspecialidadRefcon,
            'IdColegio' => $empleado->Medico->Colegio->IdColegio,
        ];

        $responsableReferencia = new ReferenciaResponsable($attrs);
        $responsableReferencia->Tipo = ReferenciaResponsable::TIPO_REFERENCIA;
        $this->setRelation('ResponsableReferencia', $responsableReferencia);

        $responsableEstab = new ReferenciaResponsable($attrs);
        $responsableEstab->Tipo = ReferenciaResponsable::TIPO_ESTABL;
        $this->setRelation('ResponsableEstab', $responsableEstab);
    }

    public function buildPaciente()
    {
        $paciente = $this->Atencion->Paciente;
        $filiacion = $this->Atencion->DatosAdicionales->SisFiliacion->idSiasis? $this->Atencion->DatosAdicionales->SisFiliacion: null;
        $pacienteReniec =   $this->getPacienteReniec($paciente->NroDocumento);

        $referenciaPaciente = new ReferenciaPaciente();

        $referenciaPaciente->IdReferencia = null;
        $referenciaPaciente->IdPaciente = $paciente->IdPaciente;
        $referenciaPaciente->IdTipoDocumento = $paciente->IdDocIdentidad;
        $referenciaPaciente->NroDocumento = $paciente->NroDocumento;
        $referenciaPaciente->NroHistoria = $paciente->NumeroHistoria;
        $referenciaPaciente->ApellidoMaterno = $paciente->ApellidoMaterno;
        $referenciaPaciente->ApellidoPaterno = $paciente->ApellidoPaterno;
        $referenciaPaciente->Nombres = $paciente->Nombres;
        $referenciaPaciente->IdTipoSexo = $paciente->IdTipoSexo;
        $referenciaPaciente->FechaNacimiento = $paciente->FechaNacimiento;
        $referenciaPaciente->Direccion = $paciente->DireccionDomicilio;

        $referenciaPaciente->IdDistritoActual = $paciente->DistritoDomicilio->IdDistrito;
        $referenciaPaciente->IdDistritoReniec = $pacienteReniec? $pacienteReniec->DistritoDomicilio->IdDistrito: null;
        $referenciaPaciente->Celular = $paciente->Telefono;

        $referenciaPaciente->IdSiaSis = $filiacion? $filiacion->idSiasis: null;
        $referenciaPaciente->IdFinanciador = $filiacion? 2: null;
        $referenciaPaciente->NroSeguro = $filiacion? $filiacion->NroAfiliacion: null;
        $referenciaPaciente->IdTipoSeguro = $filiacion? ($filiacion->Payload? $filiacion->Payload['TipoSeguro']: null) : null;
        $referenciaPaciente->FechaVencimiento = $filiacion? $filiacion->FechaCaducidad: null;
        $this->setRelation('Paciente', $referenciaPaciente);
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
