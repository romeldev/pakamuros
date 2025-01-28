<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\RecetaFrecuencia;
use App\SIGH\Models\Maestra\RecetaVia;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\User;

class KardexMedicamento extends ModelBase
{
    use SoftDeletes;
    protected $table = 'SISJAEN.dbo.EnfKardexMedicamentos';
    protected $primaryKey = 'IdMedicamento';
    public $timestamps = false;

    protected $fillable = [
        'IdKardex',
        'IdTipoFinanciamiento',
        'IdInsumo',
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
        'IdInsumo' => 'integer',
        'IdTipoFinanciamiento' => 'integer',
        'IdKardex' => 'integer',
        'IdViaAdministracion' => 'integer',
        'IdDosisRecetada' => 'integer',
        'IdFrecuencia' => 'integer',
        'FechaRegistro' => 'datetime',
        'IdEmpleado' => 'integer',
    ];

    public function insumo()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdInsumo', 'IdProducto');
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

    public function administraciones()
    {
        return $this->hasMany(KardexMedicamentoAdministracion::class, 'IdMedicamento');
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
        $exits = isset($this->IdMedicamento);
        $this->IdKardex                 = $data['IdKardex'];
        $this->IdTipoFinanciamiento     = $data['IdTipoFinanciamiento'];
        $this->IdInsumo                 = $data['IdInsumo'];
        $this->IdViaAdministracion      = $data['IdViaAdministracion'];
        $this->IdFrecuencia             = $data['IdFrecuencia'];
        $this->DosisUnitaria            = $data['DosisUnitaria'];
        $this->UnidadMedida             = $data['UnidadMedida'];
        $this->DuracionTratamiento      = $data['DuracionTratamiento'];
        $this->FrecuenciaPersonalizada  = $data['FrecuenciaPersonalizada'];
        $this->IdEmpleado               = $data['IdEmpleado'] ?? auth()->id();
        $this->Observaciones            = $data['Observaciones'] ?? null;
        $this->save();

        $json = $exits ?  json_encode($this->getChanges()) : $this->toJson();
        $accion = $exits ? 'ACTUALIZO' : 'REGISTRO';
        auditStore($this, $accion, null, $json);
        return $this;
    }

    public function deleteData()
    {
        $json = $this->toJson();
        $this->delete();
        auditStore($this, 'ELIMINO', null, $json);
        return true;
    }

}
