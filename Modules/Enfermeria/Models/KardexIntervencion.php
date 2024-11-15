<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\RecetaFrecuencia;
use App\SIGH\Models\Maestra\RecetaVia;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\User;
use Modules\Facturacion\Models\CatalogoServicio;

class KardexIntervencion extends ModelBase
{
    use SoftDeletes;
    protected $table = 'SISJAEN.dbo.EnfKardexIntervenciones';
    protected $primaryKey = 'IdIntervencion';
    public $timestamps = false;

    protected $fillable = [
        'IdKardex',
        'IdTipo',
        'IdProducto',
        'IdFrecuencia',
        'FrecuenciaPersonalizada',
        'IdEmpleado',
        'Observaciones',
    ];

    protected $casts = [
        'IdKardex' => 'integer',
        'IdTipo' => 'integer',
        'IdProducto' => 'integer',
        'IdFrecuencia' => 'integer',
        'FechaRegistro' => 'datetime',
        'IdEmpleado' => 'integer',
    ];

    public function kardex()
    {
        return $this->belongsTo(Kardex::class, 'IdKardex')->withDefault();
    }

    public function tipo()
    {
        return $this->belongsTo(KardexTipoIntervencion::class, 'IdTipo')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto')->withDefault();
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


    public function saveData($data)
    {
        $exits = $this->exists;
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

        auditStore($this, $exits ? 'ACTUALIZO' : 'REGISTRO');
        return $this;
    }

    public function deleteData()
    {
        $this->delete();
        auditStore($this, 'ELIMINO');
        return true;
    }

}
