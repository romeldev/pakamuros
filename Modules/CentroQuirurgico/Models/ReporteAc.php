<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Servicio;

class ReporteAc extends ModelBase
{
    protected $table = 'cqx_reportes_ac';

    public $primaryKey = 'IdReporteAc';
    
    public $timestamps = false;

    const TIPO_ANESTESIOLOGO = 'anestesiologo';

    const TIPO_CIRUJANO = 'cirujano';
    
    protected $fillable = [
        'TipoReporte',

        'FechaInicioAnestesia',
        'FechaFinAnestesia',
        'FechaInicioCirugia',
        'FechaFinCirugia',

        'IdSolicitudSop',
        'UltimoAnestEnSala',
        'IdUltimoAnestesiologo',
        'IdTipoAnestesiaAplicada',
        'OtraAnestesiaAplicada',
        'Grafica',
        'Balance',
        'IdTipoRecuentoGasa',
        'RecuentoGasasObservacion',
        'Induccion',
        'Mantenimiento',
        'RecuperacionPostAnestesica',
        'CondicionAbandonarSop',
        'Indicaciones',
        'IdDestinoPaciente',
        'IdServicioDestino',
        'OtroDestinoPaciente',

        'HallazgosQuirurgicos',
        'ProcedimientoQuirurgico',
        'MuestraQuirurgica',
        'SolicitudPatologica',
        'ObservacionesCirujano',
    ];

    protected $casts = [
        'FechaInicioAnestesia' => 'datetime',
        'FechaFinAnestesia' => 'datetime',
        'FechaInicioCirugia' => 'datetime',
        'FechaFinCirugia' => 'datetime',

        'IdSolicitudSop' => 'integer',
        'UltimoAnestEnSala' => 'boolean',
        'IdUltimoAnestesiologo' => 'integer',
        'IdTipoAnestesiaAplicada' => 'integer',
        'IdTipoRecuentoGasa' => 'integer',
        'IdDestinoPaciente' => 'integer',
        'IdServicioDestino' => 'integer',

        'MuestraQuirurgica' => 'boolean',
    ];

    public function destinoPaciente()
    {
        return $this->belongsTo(DestinoPaciente::class, 'IdDestinoPaciente', 'IdDestinoPaciente')->withDefault();
    }

    public function servicioDestino()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioDestino', 'IdServicio')->withDefault();
    }

    public function recuentoGasa()
    {
        return $this->belongsTo(TipoRecuentoGasa::class, 'IdTipoRecuentoGasa', 'IdTipoRecuentoGasa')->withDefault();
    }

    public function anestesiaAplicada()
    {
        return $this->belongsTo(TipoAnestesia::class, 'IdTipoAnestesiaAplicada', 'IdTipoAnestesia')->withDefault();
    }

    public function reporteAcDiagnosticos()
    {
        return $this->hasMany(ReporteAcDiagnostico::class, 'IdReporteAc', 'IdReporteAc');
    }

    public function reporteAcCirugias()
    {
        return $this->hasMany(ReporteAcCirugia::class, 'IdReporteAc', 'IdReporteAc');
    }

    public function reporteAcDrenajes()
    {
        return $this->hasMany(ReporteAcDrenaje::class, 'IdReporteAc', 'IdReporteAc');
    }

    public function diagnosticosPostSop()
    {
        return $this->reporteAcDiagnosticos()->where('Contexto', 'post-sop');
    }

    public function cirugiasRealizadas()
    {
        return $this->reporteAcCirugias()->where('Contexto', 'realizada');
    }

    public function drenajesAnest()
    {
        return $this->reporteAcDrenajes();
        // return $this->reporteAcDrenajes()->where('Contexto', 'anest');
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(CatalogoDiagnostico::class, ReporteAcDiagnostico::class, 'IdReporteAc', 'IdDiagnostico', 'IdReporteAc', 'IdDiagnostico');
    }

    public function cirugias()
    {
        return $this->belongsToMany(CatalogoServicio::class, ReporteAcCirugia::class, 'IdReporteAc', 'IdProducto', 'IdReporteAc', 'IdProducto');
    }

    public function drenajes()
    {
        return $this->belongsToMany(TipoDrenaje::class, ReporteAcDrenaje::class, 'IdReporteAc', 'IdTipoDrenaje', 'IdReporteAc', 'IdTipoDrenaje');
    }

    public function solicitudSop()
    {
        return $this->belongsTo(SOPSolicitud::class, 'IdSolicitudSop', 'id');
    }

    public function saveDiagnosticos($Contexto, $data)
    {
        $detalles = collect($data)->mapWithKeys(function ($row) use($Contexto) {
            return [
                $row['IdDiagnostico'] => [
                    'Contexto' => $Contexto,
                ]
            ];
        })->toArray();

        $this->diagnosticos()->sync($detalles);
    }


    public function saveCirugias($Contexto, $data)
    {
        $detalles = collect($data)->mapWithKeys(function ($row) use($Contexto) {
            return [
                $row['IdProducto'] => [
                    'IdDiagnostico' => $row['IdDiagnostico'],
                    'Tipo' => $row['Tipo'],
                    'Contexto' => $Contexto,
                ]
            ];
        })->toArray();

        $this->cirugias()->sync($detalles);
    }

    public function saveDrenajes($Contexto, $data)
    {
        $detalles = collect($data)->mapWithKeys(function ($row) use($Contexto) {
            return [
                $row['IdTipoDrenaje'] => [
                    'Cantidad' => $row['Cantidad'],
                    'Observacion' => $row['Observacion'],
                    'Contexto' => $Contexto,
                ]
            ];
        })->toArray();

        $this->drenajes()->sync($detalles);
    }
}
