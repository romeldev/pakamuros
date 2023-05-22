<?php

namespace Modules\Rehabilitacion\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Servicio;

class OrdenTerapia extends ModelBase {

    protected $table = 'reh_ordenes_terapias';

    protected $primaryKey = 'IdOrdenTerapia';

    public $timestamps = false;

    const ESTADO_REGISTRADO = 1;
    const ESTADO_INICIADO = 2;
    const ESTADO_FINALIZADO = 3;
    const ESTADO_CANCELADO = 3;

    const EVOLUCION_FAVORABLE = 1;
    const EVOLUCION_ESTACIONARIO = 2;
    const EVOLUCION_DESFAVORABLE = 3;

    protected $fillable = [
        'IdAtencion',
        'IdServicio',
        'IdMedico',
        'Fecha',
        'Estado',

        'IdTerapia',
        'IdTerapia',
        'Cantidad',
        'Frecuencia',
        'Indicaciones',

        'Evolucion',
        'Observacion',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdServicio' => 'integer',
        'IdMedico' => 'integer',
        'Fecha' => 'datetime',
        'Estado' => 'integer',

        'IdTerapia' => 'integer',
        'Cantidad' => 'integer',

        'Evolucion' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico')->withDefault();
    }

    public static function tiposEstados()
    {
        return collect([
            (object) [ 'value' => self::ESTADO_REGISTRADO, 'text' => 'REGISTRADO' ],
            (object) [ 'value' => self::ESTADO_INICIADO, 'text' => 'INICIADO' ],
            (object) [ 'value' => self::ESTADO_FINALIZADO, 'text' => 'FINALIZADO' ],
            (object) [ 'value' => self::ESTADO_CANCELADO, 'text' => 'CANCELADO' ],
        ]);
    }

    public static function tiposEvoluciones()
    {
        return collect([
            (object) [ 'value' => self::EVOLUCION_FAVORABLE, 'text' => 'FAVORABLE' ],
            (object) [ 'value' => self::EVOLUCION_ESTACIONARIO, 'text' => 'ESTACIONARIO' ],
            (object) [ 'value' => self::EVOLUCION_DESFAVORABLE, 'text' => 'DESFAVORABLE' ],
        ]);
    }

    public function getEstadoTextAttribute()
    {
        $item = self::tiposEstados()->firstWhere('value', $this->Estado);
        return $item? $item->text: '';
    }

    public function getEvolucionTextAttribute()
    {
        $item = self::tiposEvoluciones()->firstWhere('value', $this->Evolucion);
        return $item? $item->text: '';
    }

    public function terapia()
    {
        return $this->belongsTo(Terapia::class, 'IdTerapia', 'IdTerapia');
    }

    public function sesiones()
    {
        return $this->hasMany(SesionTerapia::class, 'IdOrdenTerapia', 'IdOrdenTerapia');
    }

    public function procedimientos()
    {
        return $this->belongsToMany(
            Procedimiento::class, 'reh_ordenes_procedimientos', 'IdOrdenTerapia', 'IdProcedimiento')
            ->withPivot([
                'Indicaciones',
            ]);
    }

    public function saveData($request)
    {
        $this->IdAtencion = $request->IdAtencion;
        $this->IdServicio = $request->IdServicio;
        $this->IdMedico = $request->IdMedico;
        $this->Fecha = $request->Fecha;
        $this->Estado = $request->Estado;
        $this->IdTerapia = $request->IdTerapia;
        $this->IdTerapia = $request->IdTerapia;
        $this->Cantidad = $request->Cantidad;
        $this->Frecuencia = $request->Frecuencia;
        $this->Indicaciones = $request->Indicaciones;
        $this->save();
        $this->saveProcedimientos($request->Procedimientos);
        // dd('OrdenTerapia', $this->load('Procedimientos')->toArray());
        return $this;
    }

    public function saveProcedimientos($data)
    {
        $data = collect($data);
        $data = $data->mapWithKeys(function($row){
            return [
                $row['IdProcedimiento'] => [
                    'Indicaciones' => $row['Indicaciones'],
                ]
            ];
        })->toArray();
        return $this->Procedimientos()->sync($data);
    }

    public function removeData()
    {
        $this->sesiones()->delete();
        return $this->delete();
    }
}

