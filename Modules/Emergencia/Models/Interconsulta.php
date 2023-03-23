<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Evolucion;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Maestra\MotivoInterconsulta;
use App\SIGH\Models\Maestra\TipoInterconsulta;
use Modules\Emergencia\Events\HandleInterconsulta;

class Interconsulta extends ModelBase {

    protected $table = "interconsultas";

    protected $primaryKey = 'IdInterconsulta';

    public $timestamps = false;

    const ESTADO_SOLICITADO = 1;

    const ESTADO_ATENDIDO = 2;

    protected $fillable = [
        'IdAtencion',
        'IdEvolucion',
        'IdPaciente',
        'Estado',
        'IdServicio',
        'IdEspecialidadSolicitante',
        'IdMedicoSolicitante',
        'Resumen',
        'IdMotivoInterconsulta',
        'FechaSolicitud',
        'IdEspecialidadSolicitada',
        'IdMedicoSolicitado',
        'FechaRespuesta',
        'Hallazgos',
        'Sugerencias',
        'IdTipoInterconsulta',
    ];

    protected  $appends  = [
        'EstadoItem'
    ];

    protected $casts = [
        'Estado' => 'integer',
        'IdAtencion' => 'integer',
        'IdEvolucion' => 'integer',
        'IdPaciente' => 'integer',
        'IdServicio' => 'integer',
        'IdEspecialidadSolicitante' => 'integer',
        'IdMedicoSolicitante' => 'integer',
        'IdMotivoInterconsulta' => 'integer',

        'IdEspecialidadSolicitada' => 'integer',
        'IdMedicoSolicitado' => 'integer',
        'IdTipoInterconsulta' => 'integer',

        'FechaRespuesta' => 'datetime',
        'FechaSolicitud' => 'datetime',
    ];

    public static function estados()
    {
        return collect([
            (object) [ 'value' => self::ESTADO_SOLICITADO, 'text' => 'SOLICITADO', 'color' => 'blue' ],
            (object) [ 'value' => self::ESTADO_ATENDIDO, 'text' => 'ATENDIDO', 'color' => 'green' ],
        ]);
    }

    public function getEstadoItemAttribute()
    {
        $item = self::estados()->firstWhere('value', $this->Estado);
        return $item;
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion')->withDefault();
    }

    public function especialidadSolicitante()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidadSolicitante', 'IdEspecialidad')->withDefault();
    }

    public function especialidadSolicitada()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidadSolicitada', 'IdEspecialidad')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    public function medicoSolicitante()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoSolicitante', 'IdMedico')->withDefault();
    }

    public function medicoSolicitado()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoSolicitado', 'IdMedico')->withDefault();
    }

    public function motivoInterconsulta()
    {
        return $this->belongsTo(MotivoInterconsulta::class, 'IdMotivoInterconsulta', 'IdMotivoInterconsulta')->withDefault();
    }

    public function tipoInterconsulta()
    {
        return $this->belongsTo(TipoInterconsulta::class, 'IdTipoInterconsulta', 'IdTipoInterconsulta')->withDefault();
    }

    public function interconsultaDiagnosticos()
    {
        return $this->hasMany(InterconsultaDiagnostico::class, 'IdInterconsulta', 'IdInterconsulta');
    }

    public function saveData($request)
    {
        $esNuevo = $this->IdInterconsulta == null;

        if($esNuevo){
            $this->Estado = Interconsulta::ESTADO_SOLICITADO;
            // $this->FechaSolicitud = now();
            $this->FechaSolicitud = $request->FechaSolicitud;
        }
        $this->IdAtencion = $request->IdAtencion;
        $this->IdEvolucion = $request->IdEvolucion;
        $this->IdServicio = $request->IdServicio;
        $this->IdPaciente = $request->IdPaciente;
        $this->IdEspecialidadSolicitante = $request->IdEspecialidadSolicitante;
        $this->IdMedicoSolicitante = $request->IdMedicoSolicitante;
        $this->IdEspecialidadSolicitada = $request->IdEspecialidadSolicitada;
        $this->IdMotivoInterconsulta = $request->IdMotivoInterconsulta;
        $this->Resumen = $request->Resumen;
        $this->save();

        $esNuevo==false && $this->interconsultaDiagnosticos()->where('Tipo', InterconsultaDiagnostico::TIPO_SOLICITUD)->delete();

        $this->saveInterconsultaDiagnosticos($request->Diagnosticos);

        HandleInterconsulta::dispatch($this, $esNuevo? 'create': 'update');

        // dd('interconsulta', $this->load('interconsultaDiagnosticos')->toArray());

        return $this;
    }

    public function saveInterconsultaDiagnosticos($diagnosticos)
    {
        $interconsultaDiagnosticos = collect($diagnosticos)->map(function($row){
            return new InterconsultaDiagnostico([
                'IdDiagnostico' => $row['IdDiagnostico'],
                // 'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
                'Tipo' => $row['Tipo'],
            ]);
        });

        $this->interconsultaDiagnosticos()->saveMany($interconsultaDiagnosticos);
        // dd($interconsultaDiagnosticos->toArray());
        return $interconsultaDiagnosticos;
    }

    public function saveRespuesta($request)
    {
        $tieneRespuesta = $this->FechaRespuesta != null;
        if($tieneRespuesta == false){
            $this->Estado = Interconsulta::ESTADO_ATENDIDO;
            // $this->FechaRespuesta = now();
            $this->FechaRespuesta = $request->FechaRespuesta;
        }
        $this->IdTipoInterconsulta = $request->IdTipoInterconsulta;
        $this->IdMedicoSolicitado = $request->IdMedicoSolicitado;
        $this->Hallazgos = $request->Hallazgos;
        $this->Sugerencias = $request->Sugerencias;
        $this->save();

        $tieneRespuesta && $this->interconsultaDiagnosticos()->where('Tipo', InterconsultaDiagnostico::TIPO_RESPUESTA)->delete();

        $this->saveInterconsultaDiagnosticos($request->diagnosticos);
        // dd('interconsulta', $this->load('interconsultaDiagnosticos')->toArray());
        return $this;
    }

    public function saveConsulta($request)
    {
        $this->Consulta = $request->Consulta;
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        $this->interconsultaDiagnosticos()->delete();
        $this->delete();
        HandleInterconsulta::dispatch($this, 'delete');
    }
}
