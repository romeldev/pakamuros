<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\RecetaDosis;
use App\SIGH\Models\Maestra\RecetaFrecuencia;
use App\SIGH\Models\Maestra\RecetaVia;
use App\User;

class KardexSolucion extends ModelBase {
    protected $table = 'EnfKardexSoluciones';
    protected $primaryKey = 'IdSolucion';
    public $timestamps = false;

    protected $fillable = [
        'IdSeguimiento',
        'Solucion',
        'IdViaAdministracion',
        'IdDosisRecetada',
        'IdFrecuencia',
        'DosisUnitaria',
        'UnidadMedida',
        'DuracionTratamiento',
        // 'FechaRegistro',
        'IdEmpleado',
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'IdViaAdministracion' => 'integer',
        'IdDosisRecetada' => 'integer',
        'IdFrecuencia' => 'integer',
        'FechaRegistro' => 'datetime',
        'IdEmpleado' => 'integer',
    ];

    public function seguimiento()
    {
        return $this->belongsTo(KardexSeguimiento::class, 'IdSeguimiento')->withDefault();
    }

    public function via()
    {
        return $this->belongsTo(RecetaVia::class, 'IdViaAdministracion')->withDefault();
    }

    public function dosis()
    {
        return $this->belongsTo(RecetaDosis::class, 'idDosisRecetada', 'idDosis')->withDefault();
    }

    public function frecuencia()
    {
        return $this->belongsTo(RecetaFrecuencia::class, 'IdFrecuencia', 'IdFrecuencia')->withDefault();
    }

    public function empleado()
    {
        return $this->belongsTo(User::class, 'IdEmpleado')->withDefault();
    }

    public function insumos(){
        return $this->hasMany(KardexSolucionInsumo::class, 'IdSolucion');
    }

    public function saveData($data)
    {
        $exits = isset($this->IdSolucion);
        $this->IdSeguimiento = $data['IdSeguimiento'];
        $this->Solucion = $data['Solucion'];
        $this->IdViaAdministracion = $data['IdViaAdministracion'];
        $this->IdDosisRecetada = $data['IdDosisRecetada'];
        $this->IdFrecuencia = $data['IdFrecuencia'];
        $this->DosisUnitaria = $data['DosisUnitaria'];
        $this->UnidadMedida = $data['UnidadMedida'];
        $this->DuracionTratamiento = $data['DuracionTratamiento'];
        $this->IdEmpleado = $data['IdEmpleado'] ?? auth()->user()->IdEmpleado;

        auditStore($this, $exits ? 'ACTUALIZO' : 'REGISTRO');
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}

