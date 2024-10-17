<?php

namespace Modules\Center\Core\Json;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Center\Services\CTool;

class TramaJsonBuilder
{
    protected Atencion $atencion;

    protected $estab;

    public function __construct(int $IdAtencion)
    {
        $this->estab = str_pad(param('DATOS_GENERALES.CODIGO'), 8, '0', STR_PAD_LEFT);

        if($IdAtencion){
            $this->loadAtencion($IdAtencion);
        }
    }

    public function setAtencion(Atencion $atencion)
    {
        $this->atencion = $atencion;
    }

    public function loadAtencion($IdAtencion)
    {
        $resource = Atencion::with([
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',

            'RecetasFarm.Detalles.RecetaFarm.Medico.Empleado',
            'RecetasFarm.Detalles.Item',
            'RecetasFarm.Detalles.Via',

            'RecetasServ.Detalles.RecetaServ.Medico.Empleado',
            'RecetasServ.Detalles.Item',

            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',
            'Procedimientos.Responsable',

            'AtencionInterconsultas.MotivoInterconsulta',
            'AtencionInterconsultas.MedicoSolicitante.Empleado',
            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',
            'AtencionInterconsultas.MotivoInterconsulta',
        ])->find($IdAtencion);

        $this->setAtencion($resource);
    }

    public function generateUniqueId(...$parts)
    {
        $value = implode('-', [$this->estab, ...$parts]);

        return $value;
    }

    public function generate()
    {
        $trama['atencion'] = $this->generateAtencion();
        $trama['paciente'] = $this->generatePaciente();
        $trama['responsable'] = $this->generateResponsable();
        $trama['diagnosticos'] = $this->generateDiagnosticos();
        $trama['medicamentos'] = $this->generateMedicamentos();
        $trama['solicitudes'] = $this->generateSolicitudes();
        $trama['procedimientos'] = $this->generateProcedimientos();
        $trama['interconsultas'] = $this->generateInterconsultas();

        return $trama;
    }

    public function generateAtencion()
    {
        $upsCodigo = $this->atencion->ServicioIngreso->Especialidad->ServicioCatalogo->CodigoSuSalud;

        $estabOrigen = $this->calEstabOrigen();
        $estabDestino = $this->calEstabDestino();

        $trama = [
            // 'tenant_code' => $this->estab,
            'registro_id' => $this->atencion->IdAtencion,
            'tipo_servicio_id' => $this->atencion->IdTipoServicio,
            'fecha_hora' => $this->atencion->FechaHoraEgreso? $this->atencion->FechaHoraEgreso->format('Y-m-d H:i'): null,
            'ipress_codigo' => $this->estab,
            'upss_codigo' => $upsCodigo,
            'financiador_id' => $this->atencion->FuenteFinanciamiento->IdFinanciador,
            'codigo_asegurado' => $this->atencion->idFuenteFinanciamiento===3? $this->atencion->DatosAdicionales->SisFiliacion->NroAfiliacion: null,
            'origen_atencion_id' => $this->atencion->IdOrigenAtencion,
            'destino_atencion_id' => $this->atencion->IdDestinoAtencion,

            'origen_ipress_codigo' => $estabOrigen['ipress_codigo'],
            'origen_numero_ref' => $estabOrigen['numero_ref'],
            'origen_estado_ref' => $estabOrigen['estado_ref'],
            
            'destino_ipress_codigo' => $estabDestino['ipress_codigo'],
            'destino_numero_ref' => $estabDestino['numero_ref'],
            'destino_estado_ref' => $estabDestino['estado_ref'],

            'fecha_prox_cita' => $this->atencion->DatosAdicionales->ProximaCita? $this->atencion->DatosAdicionales->ProximaCita->format('Y-m-d'): null,
            'observaciones' => $this->atencion->AtencionCe->CitaObservaciones,
            'derivacion_servicio' => null,

            'enfermedad' => $this->calEnfermedad(),
            'signos_vitales' => $this->calSignosVitales(),
            'examen_fisico' => $this->calExamenFisico(),
            'antecedentes' => $this->calAntecedentes(),
        ];

        return $trama;
    }

    public function generateResponsable()
    {
        $responsable = $this->atencion->IdTipoServicio === 1? $this->atencion->MedicoIngreso: $this->atencion->MedicoEgreso;

        $empleado = $responsable->Empleado;

        $trama = [
            // 'tenant_code' => $this->estab,
            'registro_id' => $empleado->IdEmpleado,
            'tipo_documento_id' => $empleado->idTipoDocumento,
            'numero_documento' => $empleado->NroDocumento,
            'apellido_paterno' => $empleado->ApellidoPaterno,
            'apellido_materno' => $empleado->ApellidoMaterno,
            'nombres' => $empleado->Nombres,
            'tipo_sexo_id' => $empleado->IdTipoSexo,
            'fecha_nacimiento' => $empleado->FechaNacimiento? $empleado->FechaNacimiento->format('Y-m-d') : null,
            'colegiatura' => $empleado->Medico->Colegiatura,
            'rne' => $empleado->Medico->rne,
            'telefono' => in_array($empleado->telefono, ['0', '1'])? null: $empleado->telefono,
            'correo' => in_array($empleado->correo, ['0', '1'])? null: $empleado->correo,
        ];

        return $trama;
    }

    public function generatePaciente()
    {
        $paciente = $this->atencion->Paciente;

        $trama = [
            // 'tenant_code' => $this->estab,
            'registro_id' => $paciente->IdPaciente,
            'tipo_documento_id' => $paciente->DocIdentidad->IdDocIdentidad,
            'numero_documento' => $paciente->NroDocumento,
            'numero_archivo' => $paciente->NumeroArchivo,
            'apellido_paterno' => $paciente->ApellidoPaterno,
            'apellido_materno' => $paciente->ApellidoMaterno,
            'nombres' => CTool::join($paciente->PrimerNombre, $paciente->SegundoNombre, $paciente->TercerNombre),
            'tipo_sexo_id' => $paciente->IdTipoSexo,
            'fecha_nacimiento' => $paciente->FechaNacimiento? $paciente->FechaNacimiento->format('Y-m-d') : null,
            'grado_instruccion_id' => $paciente->GradoInstruccion->CodigoCentral,
            'estado_civil_id' => $paciente->EstadoCivil->CodigoCentral,
            'ocupacion_id' => $paciente->IdTipoOcupacion,
            'idioma_id' => $paciente->IdIdioma,
            'etnia_codigo' => $paciente->IdEtnia,
            'religion' => $paciente->Religion,
            'telefono' => $paciente->Telefono,
            'correo' => $paciente->Correo,
            'direccion' => $paciente->DireccionDomicilio,
            'ubigeo_domicilio' => CTool::formatUbigeo($paciente->IdDistritoNacimiento),
            'ubigeo_procedencia' => CTool::formatUbigeo($paciente->IdDistritoProcedencia),
            'ubigeo_nacimiento' => CTool::formatUbigeo($paciente->IdDistritoDomicilio),

            'cp_domicilio_id' => $paciente->IdCentroPobladoDomicilio,
            'cp_procedencia_id' => $paciente->IdCentroPobladoProcedencia,
            'cp_nacimiento_id' => $paciente->IdCentroPobladoNacimiento,

            'grupo_sanguineo' => $paciente->GrupoSanguineo,
            'factor_rh' => $paciente->FactorRh=='+'? 'P': ($paciente->FactorRh=='-'? 'N': null),
            'contactos' => $this->calContactos()
        ];

        return $trama;
    }

    public function generateDiagnosticos()
    {
        $trama = [];

        $detalles = $this->atencion->AtencionDiagnosticos;

        foreach($detalles as $detalle)
        {
            $trama[] = [
                // 'tenant_code' => $this->estab,
                'registro_id'  => $detalle->IdAtencionDiagnostico,
                'ciex_codigo'  => $detalle->Diagnostico->Codigo,
                'tipo'  => $detalle->SubClasificacionDx->Codigo,
                'tipo_ie'  => 'E',
            ];
        }

        return $trama;
    }

    public function generateProcedimientos()
    {
        $trama = [];

        $detalles = $this->atencion->Procedimientos;

        foreach($detalles as $detalle)
        {
            $responsable = $detalle->Responsable;

            $trama[] = [
                // 'tenant_code' => $this->estab,
                'registro_id' => $detalle->IdAtencionProcedimiento,
                'cpms_codigo' => $detalle->Producto->Codigo,
                'ciex_codigo' => $detalle->Diagnostico->Codigo,
                'cantidad_solicitada' => $detalle->CantidadSolicitada,
                'cantidad_ejecutada' => $detalle->CantidadEjecutada,
                'resultado' => $detalle->Observacion,
                'observaciones' => $detalle->Resultado,
                'tipo_documento_id' => $responsable->idTipoDocumento,
                'numero_documento' => $responsable->NroDocumento,
                'fecha' => $detalle->FechaRegistro->format('Y-m-d H:i'),
            ];
        }

        return $trama;
    }

    public function generateMedicamentos()
    {
        $trama = [];

        $detalles = $this->atencion->RecetasFarm->pluck('Detalles')->flatten();

        foreach($detalles as $detalle)
        {
            $responsable = $detalle->RecetaFarm->Medico->Empleado;

            $trama[] = [
                // 'tenant_code' => $this->estab,
                'registro_id' => $detalle->RecetaFarm->idReceta.'-'.$detalle->idItem,
                'codigo' => $detalle->Item->Codigo,
                'ciex_codigo' => $detalle->Diagnostico->Codigo,
                'cantidad_solicitada' => $detalle->CantidadPedida,
                'cantidad_despachada' => $detalle->CantidadDespachada,
                'indicaciones' => $detalle->Indicacion2,
                'tipo_documento_id' => $responsable->idTipoDocumento,
                'numero_documento' => $responsable->NroDocumento,
                'fecha' => $detalle->RecetaFarm->FechaReceta->format('Y-m-d H:i'),
            ];
        }

        return $trama;
    }

    public function generateSolicitudes()
    {
        $trama = [];

        $detalles = $this->atencion->RecetasServ->pluck('Detalles')->flatten();

        foreach($detalles as $detalle)
        {
            $responsable = $detalle->RecetaServ->Medico->Empleado;

            $trama[] = [
                // 'tenant_code' => $this->estab,
                'registro_id' => $detalle->RecetaServ->idReceta.'-'.$detalle->idItem,
                'tipo' => $this->calTipoSolicitud($detalle->RecetaServ->IdPuntoCarga),
                'cpms_codigo' => $detalle->Item->Codigo,
                'ciex_codigo' => $detalle->Diagnostico->Codigo,
                'cantidad_solicitada' => $detalle->CantidadPedida,
                'cantidad_despachada' => $detalle->CantidadDespachada,
                'indicaciones' => $detalle->observaciones,
                'tipo_documento_id' => $responsable->idTipoDocumento,
                'numero_documento' => $responsable->NroDocumento,
                'fecha' => $detalle->RecetaServ->FechaReceta->format('Y-m-d H:i'),
            ];
        }

        return $trama;
    }
    
    public function generateInterconsultas()
    {
        $trama = [];

        $detalles = $this->atencion->AtencionInterconsultas;

        foreach($detalles as $detalle)
        {
            $responsable = $detalle->MedicoSolicitante->Empleado;

            $dx = $detalle->InterconsultaDiagnosticos->first();

            // $IdEspecialidad = $detalle->IdEspecialidadSolicitada;
            // TODO: para simular especialidades validas en la central, se necesita homologar estos codigos en local
            $IdEspecialidad = rand(3, 92);

            $trama[] = [
                // 'tenant_code' => $this->estab,
                'registro_id' => $detalle->IdInterconsulta,
                'especialidad_id' => $IdEspecialidad,
                'ciex_codigo' => $dx->Diagnostico->Codigo,
                'motivo' => $detalle->MotivoInterconsulta->Descripcion,
                'resumen' => $detalle->Resumen,
                'tipo_documento_id' => $responsable->idTipoDocumento,
                'numero_documento' => $responsable->NroDocumento,
                'fecha' => $detalle->FechaSolicitud->format('Y-m-d H:i'),
            ];
        }

        return $trama;
    }

    public function calTipoSolicitud($IdPuntoCarga)
    {
        if(in_array($IdPuntoCarga, [2, 3])){
            return 'LAB';
        }else if(in_array($IdPuntoCarga, [20, 21, 22, 23])){
            return 'IMG';
        }else if(in_array($IdPuntoCarga, [2040])){
            return 'PRO';
        }else{
            return 'OTRO';
        }
    }

    public function calEstabOrigen()
    {
        $data = [
            'ipress_codigo' => null,
            'numero_ref' => null,
            'estado_ref' => null,
        ];

        if($this->atencion->Origen->Codigo === 'R' || $this->atencion->Origen->Codigo === 'C'){
            $estabCodigo = trim($this->atencion->DatosAdicionales->EstablecimientoOrigen->Codigo);
            $data['ipress_codigo'] = CTool::formatIpress($estabCodigo);
            $data['numero_ref'] = $this->atencion->DatosAdicionales->NroReferenciaOrigen;
        }
        return $data;
    }

    public function calEstabDestino()
    {
        $data = [
            'ipress_codigo' => null,
            'numero_ref' => null,
            'estado_ref' => null,
        ];
        if($this->atencion->DestinoAtencion->Codigo === 'R' || $this->atencion->DestinoAtencion->Codigo === 'C'){
            $estabCodigo = trim($this->atencion->DatosAdicionales->EstablecimientoDestino->Codigo);
            $data['ipress_codigo'] = CTool::formatIpress($estabCodigo);
            $data['numero_ref'] = $this->atencion->DatosAdicionales->NroReferenciaDestino;
        }
        return $data;
    }

    public function calEnfermedad()
    {
        if($this->atencion->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            $data = (array) $this->atencion->AtencionCe->CitaMotivoJson;
            return $data;
        }else{
            throw new \Exception('Function getSignosVitales() not implemented for the service type '.$this->atencion->IdTipoServicio);
        }
    }

    public function calSignosVitales()
    {
        if($this->atencion->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            if(!$this->atencion->TriajeCe->TriajeFecha) return null;
            return [
                'presion' => $this->atencion->TriajeCe->TriajePresion,
                'temp' => $this->atencion->TriajeCe->TriajeTemperatura,
                'pulso' => $this->atencion->TriajeCe->TriajePulso,
                'fr' => $this->atencion->TriajeCe->TriajeFrecRespiratoria,
                'fc' => $this->atencion->TriajeCe->TriajeFrecCardiaca,
                'sato2' => $this->atencion->TriajeCe->TriajeSaturacion,
                'peso' => $this->atencion->TriajeCe->TriajePeso,
                'talla' => $this->atencion->TriajeCe->TriajeTalla,
                'pab' => $this->atencion->TriajeCe->TriajePab,
                'imc' => $this->atencion->TriajeCe->Imc,
            ];
        }else{
            throw new \Exception('Function getSignosVitales() not implemented for the service type '.$this->atencion->IdTipoServicio);
        }
    }

    public function calExamenFisico()
    {
        if($this->atencion->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            $data = (array) $this->atencion->AtencionCe->CitaExamenClinicoJson;
            return $data;
        }else{
            throw new \Exception('Function getExamenFisico() not implemented for the service type '.$this->atencion->IdTipoServicio);
        }
    }

    public function calAntecedentes()
    {
        if($this->atencion->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA){
            $data = $this->atencion->Paciente->DatosAdicionales;
            return [
                [ 'quirurgico' => $data->antecedQuirurgico ],
                [ 'alergico' => $data->antecedAlergico ],
                [ 'patologico' => $data->antecedPatologico ],
                [ 'familiar' => $data->antecedFamiliar ],
                [ 'obstetrico' => $data->antecedObstetrico ],
                [ 'otro' => $data->antecedentes ],
            ];
        }else{
            throw new \Exception('Function getSignosVitales() not implemented for the service type '.$this->atencion->IdTipoServicio);
        }
    }

    public function calContactos()
    {
        $data = [];

        $paciente = $this->atencion->Paciente;

        if(trim($paciente->madreTipoDocumento) && trim($paciente->madreDocumento)){
            $data[] = [
                'tipo_contacto' => 'madre',
                'tipo_documento_id' => $paciente->madreTipoDocumento,
                'numero_documento' => $paciente->madreDocumento,
                'apellido_paterno' => $paciente->madreApellidoPaterno,
                'apellido_materno' => $paciente->madreApellidoMaterno,
                'nombres' => CTool::join($paciente->madrePrimerNombre, $paciente->madreSegundoNombre),
            ];
        }

        if(trim($paciente->padreTipoDocumento) && trim($paciente->padreDocumento)){
            $data[] = [
                'tipo_contacto' => 'padre',
                'tipo_documento_id' => $paciente->padreTipoDocumento,
                'numero_documento' => $paciente->padreDocumento,
                'apellido_paterno' => $paciente->padreApellidoPaterno,
                'apellido_materno' => $paciente->padreApellidoMaterno,
                'nombres' => CTool::join($paciente->padrePrimerNombre, $paciente->padreSegundoNombre),
            ];
        }

        return $data;
    }
}