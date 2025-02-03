<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\TipoFinanciamiento;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\SIGH\Models\Maestra\RecetaFrecuencia;
use App\SIGH\Models\Maestra\RecetaVia;
use App\User;

class KardexSolucion extends ModelBase
{
    use SoftDeletes;
    protected $table = 'EnfKardexSoluciones';
    protected $primaryKey = 'IdSolucion';
    public $timestamps = false;

    protected $fillable = [
        'IdTipoSolucion',
        'IdKardex',
        'IdTipoFinanciamiento',
        'Solucion',
        'Abreviatura',
        'IdViaAdministracion',
        'IdFrecuencia',
        'DosisUnitaria',
        'UnidadMedida',
        'DuracionTratamiento',
        'FrecuenciaPersonalizada',
        // 'FechaRegistro',
        'IdEmpleado',
        'Observaciones',
    ];

    protected $casts = [
        'IdTipoSolucion' => 'integer',
        'IdTipoFinanciamiento' => 'integer',
        'IdKardex' => 'integer',
        'IdViaAdministracion' => 'integer',
        'IdDosisRecetada' => 'integer',
        'IdFrecuencia' => 'integer',
        'FechaRegistro' => 'datetime',
        'IdEmpleado' => 'integer',
    ];

    public function tipo()
    {
        return $this->belongsTo(TipoSolucion::class, 'IdTipoSolucion')->withDefault();
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdTipoFinanciamiento')->withDefault();
    }

    public function kardex()
    {
        return $this->belongsTo(Kardex::class, 'IdKardex')->withDefault();
    }

    public function via()
    {
        return $this->belongsTo(RecetaVia::class, 'IdViaAdministracion')->withDefault();
    }

    public function frecuencia()
    {
        return $this->belongsTo(RecetaFrecuencia::class, 'IdFrecuencia', 'IdFrecuencia')->withDefault();
    }

    public function empleado()
    {
        return $this->belongsTo(User::class, 'IdEmpleado')->withDefault();
    }

    public function insumos()
    {
        return $this->hasMany(KardexSolucionInsumo::class, 'IdSolucion');
    }

    public function administraciones()
    {
        return $this->hasMany(KardexSolucionAdministracion::class, 'IdSolucion');
    }

    public function getFrecuenciaTextAttribute()
    {
        return $this->IdFrecuencia == 1 ? $this->FrecuenciaPersonalizada : $this->frecuencia->Descripcion;
    }

    public function getDosisTextAttribute()
    {
        return $this->DosisUnitaria . ' ' . $this->UnidadMedida;
    }

    public function saveData($data)
    {
        $exits = isset($this->IdSolucion);
        $this->IdTipoSolucion = $data['IdTipoSolucion'];
        $this->IdKardex = $data['IdKardex'];
        $this->IdTipoFinanciamiento = $data['IdTipoFinanciamiento'];
        $this->Solucion = $data['Solucion'];
        $this->Abreviatura = $data['Abreviatura'];
        $this->IdViaAdministracion = $data['IdViaAdministracion'];
        $this->DosisUnitaria = $data['DosisUnitaria'];
        $this->UnidadMedida = strtoupper($data['UnidadMedida']);
        $this->IdFrecuencia = $data['IdFrecuencia'];
        $this->DuracionTratamiento = $data['DuracionTratamiento'];
        $this->FrecuenciaPersonalizada = $data['FrecuenciaPersonalizada'] ?? null;
        $this->IdEmpleado = $data['IdEmpleado'] ?? auth()->user()->IdEmpleado;
        $this->Observaciones = $data['Observaciones'] ?? null;
        $this->save();
        //detalles
        $insumos = collect($data['Insumos']);
        //eliminados
        $insumosActuales = $this->insumos->pluck('IdSolucionInsumo');
        $insumosEliminar = $insumosActuales->diff($insumos->pluck('IdSolucionInsumo'));
        KardexSolucionInsumo::whereIn('IdSolucionInsumo', $insumosEliminar)->delete();
        //guardar o actualizar
        $insumos->map(function ($insumo) {
            $item = isset($insumo['IdSolucionInsumo']) ? KardexSolucionInsumo::find($insumo['IdSolucionInsumo']) : new KardexSolucionInsumo();
            $insumo['IdSolucion'] = $this->IdSolucion;
            return $item->saveData($insumo);
        });

        $json = $exits ?  json_encode($this->getChanges()) : $this->toJson();
        $accion = $exits ? 'ACTUALIZO' : 'REGISTRO';
        auditStore($this, $accion, null, $json);
        return $this;
    }

    public function deleteData()
    {
        if ($this->administraciones()->count() > 0)  throw new \Exception("No se puede eliminar la solución, ya tiene administraciones registradas");
        $json = $this->toJson();
        $this->delete();
        auditStore($this, 'ELIMINO', null, $json);
        return true;
    }
}
