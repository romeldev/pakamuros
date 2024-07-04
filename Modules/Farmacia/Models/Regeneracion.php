<?php

namespace Modules\Farmacia\Models;

use App\Models\Farmacia\FarmAlmacen;
use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\User;

class Regeneracion extends ModelBase
{
    protected $table = 'FarmRegeneraciones';

    protected $fillable     = [
        'IdAlmacen',
        'IdEmpleado',
    ];

    protected $casts = [
        'IdAlmacen' => 'integer',
        'IdEmpleado' => 'integer',
    ];

    public function scopeProcesando($query)
    {
        return $query->whereHas('pendientes');
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdProducto');
    }

    public function almacen()
    {
        return $this->belongsTo(FarmAlmacen::class, 'IdAlmacen');
    }

    public function empleado()
    {
        return $this->belongsTo(User::class, 'IdEmpleado');
    }

    public function detalles()
    {
        return $this->hasMany(RegeneracionDetalle::class, 'IdRegeneracion');
    }

    public function pendientes(){
        return $this->hasMany(RegeneracionDetalle::class, 'IdRegeneracion')->where('Procesando', true);
    }

    public function procesados(){
        return $this->hasMany(RegeneracionDetalle::class, 'IdRegeneracion')->where('Procesando', false);
    }
}
