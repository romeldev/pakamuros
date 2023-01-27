<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Maestra\InterconsultaMotivo;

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
        'IdServicioS',
        'IdEspecialidadS',
        'IdMedicoS',
        'ResumenS',
        'IdInterconsultaMotivo',
        'FechaS',
        'IdEspecialidadR',
        'IdMedicoR',
        'FechaR',
        'ConsultaR',
    ];

    protected  $appends  = [
        'EstadoItem'
    ];

    protected $casts = [
        'Estado' => 'integer',
        'IdAtencion' => 'integer',
        'IdPaciente' => 'integer',
        'IdServicioS' => 'integer',
        'IdEspecialidadS' => 'integer',
        'IdMedicoS' => 'integer',
        'IdEspecialidadR' => 'integer',
        'IdMedicoR' => 'integer',

        'FechaS' => 'datetime',
        'FechaR' => 'datetime',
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

    public function especialidadS()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidadS', 'IdEspecialidad')->withDefault();
    }

    public function especialidadR()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidadR', 'IdEspecialidad')->withDefault();
    }

    public function servicioS()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioS', 'IdServicio')->withDefault();
    }

    public function medicoS()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoS', 'IdMedico')->withDefault();
    }

    public function interconsultaMotivo()
    {
        return $this->belongsTo(InterconsultaMotivo::class, 'IdInterconsultaMotivo', 'IdInterconsultaMotivo')->withDefault();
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
            $this->FechaS = now();
        }
        $this->IdAtencion = $request->IdAtencion;
        $this->IdServicioS = $request->IdServicioS;
        $this->IdPaciente = $request->IdPaciente;
        $this->IdEspecialidadS = $request->IdEspecialidadS;
        $this->IdMedicoS = $request->IdMedicoS;
        $this->IdEspecialidadR = $request->IdEspecialidadR;
        $this->IdInterconsultaMotivo = $request->IdInterconsultaMotivo;
        $this->ResumenS = $request->ResumenS;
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
