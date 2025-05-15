<?php

namespace Modules\Refcon\Core;

use App\Services\ServicioRefcon;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Support\Collection;
use Modules\Refcon\Models\Contrareferencia;
use Modules\Refcon\Models\Maestro\Financiador;
use Modules\Refcon\Models\Maestro\TipoDx;
use Modules\Refcon\Models\SolicitudCita;
use Modules\Refcon\Models\SolicitudDiagnostico;
use Modules\Refcon\Models\SolicitudPaciente;
use Modules\Refcon\Models\SolicitudResponsable;
use Modules\Refcon\Models\SolicitudTratamiento;
use App\SIGH\Models\ConsultaExterna\Establecimiento;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Refcon\Models\Maestro\TipoAtencion;
use Modules\Refcon\Models\Maestro\TipoEnvio;
use Modules\Refcon\Models\Maestro\TipoRegistro;
use Modules\Refcon\Services\RefconServiceImpl;

class ContrareferenciaBuilder
{
    private Atencion $atencion;

    public function __construct($idAtencion)
    {
        $this->loadAtencion($idAtencion);
    }

    public function loadAtencion($idAtencion)
    {
        if(!$idAtencion) throw new \Exception('Debe indicar el id de la atención');

        $this->atencion = Atencion::find($idAtencion);

        if(!$this->atencion) throw new \Exception('No se encontró la atención con el id indicado');

        $this->atencion->load([
            'RecetasFarm.Detalles.Item',
            'RecetasFarm.Detalles.Diagnostico',
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
        ]);
    }

    public static function build($idAtencion): Contrareferencia
    {
        $model = (new static($idAtencion));
        return $model->buildData();
    }

    public function buildData(): Contrareferencia
    {
        $paciente = $this->buildPaciente();
        $responsable = $this->buildResponsable();
        $cita = $this->buildCita();
        $diagnosticos = $this->buildDiagnosticos();
        $tratamientos = $this->buildTratamientos($diagnosticos);
        $contrareferencia = $this->buildContrareferencia();

        $contrareferencia->setRelation('SolicitudPaciente', $paciente);
        $contrareferencia->setRelation('ResponsableSolicitud', $responsable);
        $contrareferencia->setRelation('SolicitudCita', $cita);
        $contrareferencia->setRelation('SolicitudDiagnosticos', $diagnosticos);
        $contrareferencia->setRelation('SolicitudTratamientos', $tratamientos);

        return $contrareferencia;
    }

    public function buildContrareferencia(): Contrareferencia
    {
        $model = new Contrareferencia();

        $ipressOrigen = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();

        // $CodigoUpssOrigen = $this->atencion->ServicioEgreso->Especialidad->ServicioCatalogo->CodigoSuSalud;

        $CodigoUpssOrigen = $this->atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA? '220000'
            : ($this->atencion->IdTipoServicio==TipoServicio::EMERGENCIA? '230000'
            : ($this->atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION? '240000': null));

        // dd($CodigoUpssOrigen);

        $referenciaRefcon = $this->findReferenciaRefcon();

        $model->IdAtencion = $this->atencion->IdAtencion;
        $model->CodigoTipoRegistro = TipoRegistro::SIHCE_EXTERNOS;
        $model->CodigoTipoAtencion = TipoAtencion::CONTRAREFERENCIA;
        $model->CodigoTipoEnvio = TipoEnvio::CONTRAREFERENCIA;
        $model->FechaRegistro = now();
        $model->CodigoIpressOrigen = $ipressOrigen? $ipressOrigen->CodigoSusalud : null;
        $model->CodigoUpssOrigen = $CodigoUpssOrigen;
        $model->CodigoCondicion = $this->atencion->CondicionAlta->CodigoContrareferencia;
        $model->CodigoMotivo = null;
        $model->CodigoCalificacion = null;
        $model->Recomendaciones = null;
        $model->NotasObs = null;

        if($referenciaRefcon) {
            $model->IdReferenciaOrigen = $referenciaRefcon->IdReferencia;
            $model->NroReferenciaOrigen = $referenciaRefcon->NumeroReferencia;
            $model->CodigoIpressDestino = $referenciaRefcon->CodigoIpressOrigen; // se devuelve al establecimiento que origino la referencia
            $model->CodigoUpssDestino = $referenciaRefcon->CodigoUpssOrigen; // se devuelve a la ups que origino la referencia
            // $model->CodigoEspecialidad = $referenciaRefcon->CodigoEspecialidad; // Especialidad que devuelve la referencia (asigna el medico)
        }

        return $model;
    }

    public function buildPaciente(): SolicitudPaciente
    {
        $model = new SolicitudPaciente();
        $atencionPaciente = $this->atencion->Paciente;

        $model->IdPaciente = $atencionPaciente->IdPaciente;
        $model->CodigoDocumento = $atencionPaciente->DocIdentidad->CodigoRefcon;
        $model->NroDocumento = $atencionPaciente->NroDocumento;
        $model->NroHistoria = $atencionPaciente->NroHistoriaClinica;
        $model->ApellidoMaterno = $atencionPaciente->ApellidoMaterno;
        $model->ApellidoPaterno = $atencionPaciente->ApellidoPaterno;
        $model->Nombres = $atencionPaciente->Nombres;
        $model->CodigoSexo = $atencionPaciente->IdTipoSexo==1? 'M' : ($atencionPaciente->IdTipoSexo==2? 'F': null);
        $model->FechaNacimiento = $atencionPaciente->FechaNacimiento;
        $model->Direccion = $atencionPaciente->DireccionDomicilio;
        $model->UbigeoActual = $atencionPaciente->DistritoDomicilio->CodigoReniec;
        $model->UbigeoReniec = $atencionPaciente->DistritoProcedencia->CodigoReniec;
        $model->Celular = $atencionPaciente->Telefono;
        return $model;
    }

    public function buildResponsable(): SolicitudResponsable
    {
        $model = new SolicitudResponsable();
        $atencionResponsable = $this->atencion->MedicoIngreso->Empleado;
        
        $model->Tipo = SolicitudResponsable::TIPO_CONTRAREFERENCIA;
        $model->IdEmpleado = $atencionResponsable->IdEmpleado;
        $model->CodigoDocumento = $atencionResponsable->TipoDocumento->CodigoRefcon;
        $model->NroDocumento = trim($atencionResponsable->NroDocumento);
        $model->ApellidoPaterno = $atencionResponsable->ApellidoPaterno;
        $model->ApellidoMaterno = $atencionResponsable->ApellidoMaterno;
        $model->Nombres = $atencionResponsable->Nombres;
        $model->CodigoProfesion = $atencionResponsable->TipoEmpleado->ProfesionRefcon->Codigo; //$atencionResponsable->Medico->Especialidad->ProfesionRefcon->Codigo;
        $model->CodigoColegio = $atencionResponsable->TipoEmpleado->ProfesionRefcon->Codigo; //$atencionResponsable->Medico->Especialidad->ProfesionRefcon->CodigoColegio;
        $model->CodigoSexo = $atencionResponsable->IdTipoSexo==1? 'M' : ($atencionResponsable->IdTipoSexo==2? 'F': null);
        $model->FechaNacimiento = $atencionResponsable->FechaNacimiento;

        return $model;
    }

    public function buildCita(): SolicitudCita
    {
        $model = new SolicitudCita();
        $model->IdSiaSis = $this->atencion->DatosAdicionales->SisFiliacion->idSiasis;
        $model->CodigoFinanciador = Financiador::SIS;
        $model->CodigoSeguro = (string) (int) $this->atencion->DatosAdicionales->SisFiliacion->IdTipoSeguro;
        $model->NroSeguro = $this->atencion->DatosAdicionales->SisFiliacion->NroAfiliacion;
        $model->FechaVenceSeguro = $this->atencion->DatosAdicionales->SisFiliacion->FechaCaducidad;

        return $model;
    }

    public function buildDiagnosticos(): Collection
    {
        $atencionDiagnosticos = $this->atencion->AtencionDiagnosticos;

        $data = $atencionDiagnosticos->map(function($item, $key){
            $tipoDx = TipoDx::find($item->SubClasificacionDx->Codigo);
            return new SolicitudDiagnostico([
                'Codigo' => trim($item->Diagnostico->codigoCIEsinPto),
                'NumeroDx' => $key+1,
                'CodigoTipoDx' => $tipoDx? $tipoDx->Codigo : null,
            ]);
        });

        return $data;
    }

    public function buildTratamientos($diagnosticos): Collection
    {
        $recetas = $this->atencion->RecetasFarm;

        $detalles = $recetas->pluck('Detalles')->flatten()->where('Item.TipoProducto', 0)->values();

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

        return $data;
    }

    public function findReferenciaRefcon()
    {
        $CodigoEstab = param('DATOS_GENERALES.CODIGO');
        $NroDocumento = $this->atencion->Paciente->NroDocumento;
        $IdTipoDocumento = $this->atencion->Paciente->DocIdentidad->CodigoRefcon;

        $consultaReferencias = (new RefconServiceImpl())->consultaReferencia($CodigoEstab, $IdTipoDocumento, $NroDocumento);
        $referenciasOrigen = collect($consultaReferencias['data']?? []);


        $referenciaOrigen = $referenciasOrigen->filter(function($item, $key) {

            $_ipress = (int) $item->CodigoIpressOrigen;
            $_numero = $item->NumeroReferencia;
            $_parts = explode('-', $_numero);
            $_correlativo = (int) end($_parts);

            $ipress = (int) $this->atencion->DatosAdicionales->EstablecimientoOrigen->Codigo;
            $numero = $this->atencion->DatosAdicionales->NroReferenciaOrigen;
            $parts = explode('-', $numero);
            $correlativo = (int) end($parts);

            // dd([
            //     '_ipress' => $_ipress,
            //     '_numero' => $_numero,
            //     '_correlativo' => $_correlativo,
            //     'ipress' => $ipress,
            //     'numero' => $numero,
            //     'correlativo' => $correlativo,
            // ]);

            return $_ipress===$ipress && $_correlativo===$correlativo;
        })->first();

        return $referenciaOrigen;
    }

}