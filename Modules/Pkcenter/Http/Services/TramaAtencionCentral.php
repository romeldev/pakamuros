<?php

namespace Modules\Pkcenter\Http\Services;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\TipoReferencia;

class TramaAtencionCentral
{
    public int $IdAtencion;

    public Atencion $Atencion;
    
    public function __construct($IdAtencion)
    {
        $this->IdAtencion = $IdAtencion;
    }

    public function loadAtencion()
    {
        $this->Atencion = Atencion::find($this->IdAtencion);
    }

    public function buildTrama()
    {
        $trama = [
            'atencion' => $this->buildAtencion(),
            'paciente' => $this->buildPaciente(),
            'responsable' => $this->buildResponsable(),
            'diagnosticos' => $this->builDiagnosticos(),
        ];

        dd($trama);

        return $trama;
    }

    public static function build($IdAtencion) :array
    {
        $model = new self($IdAtencion);
        $model->loadAtencion();
        return $model->buildTrama();
    }

    public function buildAtencion() :array
    {
        $ipressDestinoCodigo = null;
        $codigoRefconDestino = null;
        if($this->Atencion->DatosAdicionales->IdTipoReferenciaDestino===TipoReferencia::MINSA) { // solo referencias MINSA
            $ipressDestinoCodigo = $this->Atencion->DatosAdicionales->EstablecimientoDestino->Codigo;
            $ipressDestinoCodigo = str_pad($ipressDestinoCodigo, 8, '0', STR_PAD_LEFT);
            $codigoRefconDestino = $this->Atencion->DatosAdicionales->NroReferenciaDestino;
        }

        return [
            'financiador_id' => $this->Atencion->IdTipoFinanciamiento==2 ? 2: 9,
            'codigo_asegurado' => $this->Atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado,
            'ipress_codigo' =>  str_pad(param('DATOS_GENERALES.CODIGO'), 8, '0', STR_PAD_LEFT),
            'fecha' => $this->Atencion->FechaHoraIngreso->format('Y-m-d H:i'),
            'upss_codigo' => $this->Atencion->ServicioIngreso->Especialidad->ServicioCatalogo->CodigoSuSalud,
            'codigo_refcon' => $this->Atencion->DatosAdicionales->NroReferenciaOrigen,
            'ipress_codigo_destino' => $ipressDestinoCodigo,
            'codigo_recon_destino' => $codigoRefconDestino,
            'triaje' => $this->Atencion->TriajeCe->SignosVitalesDescripcion,
            'anamnesis' => $this->Atencion->AtencionCe->Anamnesis,
            'antecedentes' => $this->Atencion->Paciente->DatosAdicionales->AntecedentesText,
            'examen_fisico' => $this->Atencion->AtencionCe->ExamenFisico,
            'observaciones' => $this->Atencion->AtencionCe->CitaObservaciones,
        ];
    }

    public function buildPaciente() :array
    {
        $paciente = $this->Atencion->Paciente;
        return [
            'doc_id' => $paciente->IdDocIdentidad,
            'num_doc' => $paciente->NroDocumento,
            'nombre' => $paciente->ApellidosNombres,
            'sexo_id' => $paciente->IdTipoSexo,
            'nacimiento' => $paciente->FechaNacimiento->format('Y-m-d'),
            'telefono' => $paciente->Telefono,
            'correo' => $paciente->Email,
        ];
    }

    public function buildResponsable()
    {
        $responsable = $this->Atencion->MedicoIngreso->Empleado;

        return [
            'doc_id' => $responsable->idTipoDocumento,
            'num_doc' => $responsable->NroDocumento,
            'colegiatura' => $responsable->Medico->Colegiatura,
            'nombre' => $responsable->ApellidosNombres,
        ];
    }

    public function builDiagnosticos() :array
    {
        $diagnosticos = $this->Atencion->AtencionDiagnosticos;
        return $diagnosticos->map(function($dx) {
            return [
                'codigo' => $dx->Diagnostico->Codigo,
                'tipo' => $dx->SubClasificacionDx->Codigo,
            ];
        })->toArray();
    }

    public function buildMedicamentos() :array
    {
        return [];
    }

    public function buildProcedimientos() :array
    {
        return [];
    }

    public function buildSolicitudes() :array
    {
        return [];
    }
}