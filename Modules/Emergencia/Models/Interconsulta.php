<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Maestra\MotivoInterconsulta;
use App\SIGH\Models\Maestra\TipoInterconsulta;

class Interconsulta extends ModelBase {

    protected $table = "interconsultas";

    protected $primaryKey = 'IdInterconsulta';

    public $timestamps = false;

    const ESTADO_SOLICITADO = 1;

    const ESTADO_ACEPTADO = 2;

    const ESTADO_RECHAZADO = 3;

    protected $fillable = [
        'IdAtencion',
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
            (object) [ 'value' => self::ESTADO_ACEPTADO, 'text' => 'ACEPTADO', 'color' => 'green' ],
            (object) [ 'value' => self::ESTADO_RECHAZADO, 'text' => 'RECHAZADO', 'color' => 'red' ],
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
        $isNew = $this->IdInterconsulta == null;

        if($isNew){
            $this->Estado = Interconsulta::ESTADO_SOLICITADO;
            // $this->FechaSolicitud = now();
            $this->FechaSolicitud = $request->FechaSolicitud;
        }
        $this->IdAtencion = $request->IdAtencion;
        $this->IdServicio = $request->IdServicio;
        $this->IdPaciente = $request->IdPaciente;
        $this->IdEspecialidadSolicitante = $request->IdEspecialidadSolicitante;
        $this->IdMedicoSolicitante = $request->IdMedicoSolicitante;
        $this->IdEspecialidadSolicitada = $request->IdEspecialidadSolicitada;
        $this->IdMotivoInterconsulta = $request->IdMotivoInterconsulta;
        $this->Resumen = $request->Resumen;
        $this->save();
        // dd('interconsulta', $this->toArray());

        !$isNew==false && $this->interconsultaDiagnosticos()->delete();

        $this->saveInterconsultaDiagnosticos($request->diagnosticos);

        // dd('interconsulta', $this->load('interconsultaDiagnosticos')->toArray());

        return $this;
    }

    public function saveInterconsultaDiagnosticos($diagnosticos)
    {
        $interconsultaDiagnosticos = collect($diagnosticos)->map(function($row){
            return new InterconsultaDiagnostico([
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
                'Tipo' => $row['Tipo'],
            ]);
        });

        $this->interconsultaDiagnosticos()->saveMany($interconsultaDiagnosticos);
        // dd($interconsultaDiagnosticos->toArray());
        return $interconsultaDiagnosticos;
    }

    public function saveRespuesta($request)
    {
        $this->Estado = $request->Estado;
        $this->MotivoRespuesta = $request->MotivoRespuesta;
        $this->FechaRespuesta = now();
        $this->save();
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
    }
}
