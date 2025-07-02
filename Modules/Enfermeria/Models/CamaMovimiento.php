<?php

namespace Modules\Enfermeria\Models;

use App\SIGH\Models\Common\Servicio;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CamaMovimiento extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "camasMovimientos";
    protected $primaryKey = "idMovimiento";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "idCama",
        "idServicio",
        "FechaIngreso",
        "FechaSalida"
    ];

    protected $casts = [
        'idMovimiento'              => 'integer',
        'idCama'                    => 'integer',
        'idServicio'                => 'integer',
        'FechaIngreso'              => 'datetime',
        'FechaSalida'               => 'datetime',
    ];

    public function cama()
    {
        return $this->belongsTo(Cama::class, 'IdCama', 'idCama');
    }

    public static function registrar($data)
    {
         $camaMovimiento = CamaMovimiento::create($data);
         return $camaMovimiento;
    }
    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'idServicio', 'IdServicio');
    }
}
