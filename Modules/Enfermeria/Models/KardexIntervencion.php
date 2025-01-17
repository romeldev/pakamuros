<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\RecetaFrecuencia;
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
        'IdTipoFinanciamiento',
        'IdFrecuencia',
        'FrecuenciaPersonalizada',
        'IdEmpleado',
        'Observaciones',
    ];

    protected $casts = [
        'IdKardex'              => 'integer',
        'IdTipo'                => 'integer',
        'IdProducto'            => 'integer',
        'IdFrecuencia'          => 'integer',
        'IdTipoFinanciamiento'  => 'integer',
        'FechaHoraRegistro'     => 'datetime',
        'IdEmpleado'            => 'integer',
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

    public function ejecuciones()
    {
        return $this->hasMany(KardexIntervencionEjecutada::class, 'IdMedicamento');
    }

    public function getIntervencionAttribute()
    {
        return $this->IdProducto ? $this->Servicio->Nombre : $this->Tipo->Descripcion;
    }


    public function saveData($data)
    {
        $exits = isset($this->IdIntervencion);
        $this->IdKardex                 = $data['IdKardex'];
        $this->IdTipo                   = $data['IdTipo'];
        $this->IdProducto               = $data['IdProducto'];
        $this->IdTipoFinanciamiento     = $data['IdTipoFinanciamiento'];
        $this->IdFrecuencia             = $data['IdFrecuencia'];
        $this->FrecuenciaPersonalizada  = $data['FrecuenciaPersonalizada'];
        $this->IdEmpleado               = $data['IdEmpleado'] ?? auth()->id();
        $this->Observaciones            = $data['Observaciones'];
        $this->FechaHoraRegistro        = $data['FechaHoraRegistro'] ?? now();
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
