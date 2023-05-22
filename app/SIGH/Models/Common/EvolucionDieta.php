<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\DietaConsistencia;
use App\SIGH\Models\Maestra\DietaTipo1;
use App\SIGH\Models\Maestra\DietaTipo2;
use App\SIGH\Models\Maestra\DietaTipoRacion;

class EvolucionDieta extends ModelBase {

    protected $table = 'evolucion_dietas';

    protected $primaryKey = 'IdEvolucionDieta';

    public $timestamps = false;

    protected $fillable = [
        'IdEvolucion',
        'IdDietaTipoRacion',
        'IdDietaConsistencia',
        'IdDietaTipo1',
        'IdDietaTipo2',
        'VolToma',
        'ProtToma',
        'ObservacionDieta',
        'ObservacionMenu',
        'Fecha',
    ];

    protected $casts = [
        'IdEvolucion' => 'integer',
        'IdDietaTipoRacion' => 'integer',
        'IdDietaConsistencia' => 'integer',
        'IdDietaTipo1' => 'integer',
        'IdDietaTipo2' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion')->withDefault();
    }

    public function tipoRacion()
    {
        return $this->belongsTo(DietaTipoRacion::class, 'IdDietaTipoRacion', 'IdDietaTipoRacion')->withDefault();
    }

    public function consistencia()
    {
        return $this->belongsTo(DietaConsistencia::class, 'IdDietaConsistencia', 'IdDietaConsistencia')->withDefault();
    }

    public function dietaTipo1()
    {
        return $this->belongsTo(DietaTipo1::class, 'IdDietaTipo1', 'IdDietaTipo1')->withDefault();
    }

    public function dietaTipo2()
    {
        return $this->belongsTo(DietaTipo2::class, 'IdDietaTipo2', 'IdDietaTipo2')->withDefault();
    }

    public function getDietaDescripcionAttribute()
    {
        $descripcion = $this->consistencia->Descripcion;

        $this->dietaTipo1->Descripcion && $descripcion .= ' - ' . $this->dietaTipo1->Descripcion;
        $this->dietaTipo2->Descripcion && $descripcion .= ' - ' . $this->dietaTipo2->Descripcion;
        return $descripcion;
    }

    public function saveData($request)
    {

        if($this->IdEvolucionDieta==null){
            $this->IdEvolucion = $request->IdEvolucion;
            $this->Fecha = now();
        }

        $this->IdDietaTipoRacion = $request->IdDietaTipoRacion;
        $this->IdDietaConsistencia = $request->IdDietaConsistencia;
        $this->IdDietaTipo1 = $request->IdDietaTipo1;
        $this->IdDietaTipo2 = $request->IdDietaTipo2;
        $this->VolToma = $request->VolToma;
        $this->ProtToma = $request->ProtToma;
        $this->ObservacionDieta = $request->ObservacionDieta;
        $this->ObservacionMenu = $request->ObservacionMenu;

        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
