<?php

namespace App\Models\Mantenimiento;

use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Database\Eloquent\Model;

class FactCatalogoServiciosPtos extends Model
{
    public $timestamps = false;
    protected $table = 'FactCatalogoServiciosPtos';
    protected $primaryKey = null;
    public $incrementing = false;
    protected $connection = 'sqlsrv_sigh';

    protected $fillable = [
        'idPuntoCarga',
        'idProducto',
        'EsPreVenta'
    ];

    public function puntoCarga()
    {
        return $this->belongsTo(PuntoCarga::class, 'idPuntoCarga', 'IdPuntoCarga');
    }
}
