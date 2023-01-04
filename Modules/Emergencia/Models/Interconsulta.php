<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Servicio;

class Interconsulta extends ModelBase {

    protected $table = "em_interconsultas";

    protected $primaryKey = 'IdInterconsulta';

    public $timestamps = false;

    const ESTADO_SOLICITADO = 1;
    const ESTADO_ACEPTADO = 2;
    const ESTADO_RECHAZADO = 3;

    protected $fillable = [
        'Estado',
        'IdAtencion',
        'IdEstancia',
        'IdServicioSolicita',
        'IdMedicoSolicita',
        'IdServicio',
        'IdMedico',
        'MotivoSolicitud',
        'MotivoRespuesta',
        'FechaSolicitud',
        'FechaRespuesta',
        'Consulta',
    ];

    protected  $appends  = [
        'EstadoItem'
    ];

    protected $casts = [
        'Estado' => 'integer',
        'IdAtencion' => 'integer',
        'IdEstancia' => 'integer',
        'IdServicioSolicita' => 'integer',
        'IdMedicoSolicita' => 'integer',
        'IdServicio' => 'integer',
        'IdMedico' => 'integer',

        'FechaSolicitud' => 'datetime',
        'FechaRespuesta' => 'datetime',
    ];

    public function getAttributes() {
        return [
            'Estado' => self::ESTADO_SOLICITADO,
            'FechaSolicitud' => now(),
        ];
    }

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

    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdEstancia', 'IdEstancia')->withDefault();
    }

    public function servicioSolicita()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioSolicita', 'IdServicio')->withDefault();
    }

    public function medicoSolicita()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoSolicita', 'IdMedico')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico')->withDefault();
    }

    public function interconsultaDiagnosticos()
    {
        return $this->hasMany(InterconsultaDiagnostico::class, 'IdInterconsulta', 'IdInterconsulta');
    }

    public function saveSolicitud($request)
    {
        // $this->Estado = Interconsulta::ESTADO_SOLICITADO;
        // $this->FechaSolicitud = now();
        $this->IdAtencion = $request->IdAtencion;
        $this->IdEstancia = $request->IdEstancia;
        $this->IdServicioSolicita = $request->IdServicioSolicita;
        $this->IdMedicoSolicita = $request->IdMedicoSolicita;
        $this->MotivoSolicitud = $request->MotivoSolicitud;
        $this->save();
        return $this;
    }

    public function saveRespuesta($request)
    {
        $this->Estado = $request->Estado;
        $this->IdServicio = $request->IdServicio;
        $this->IdMedico = $request->IdMedico;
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
