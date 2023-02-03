<?php

namespace Modules\Caja\Models;

use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class CajaGestion extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "CajaGestion";
    protected $dateFormat   = 'd-m-Y H:i:s';
    //public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdGestionCaja";
    protected $dates        = ["FechaApertura", "FechaCierre"];
    protected $fillable = [
        'FechaApertura',
        'EstadoLote',
        'IdCaja',
        'IdTurno',
        'FechaCierre',
        'TotalCobrado',
        'IdCajero'
    ];

    protected $casts = [
        'IdCaja' => 'integer',
        'IdTurno' => 'integer',
        'IdCajero' => 'integer',
    ];

    public function scopeAperturada ($query)
    {
        return $query->where('EstadoLote', 'A');
    }

    public function caja ()
    {
        return $this->belongsTo(Caja::class, 'IdCaja');
    }

    public function turno ()
    {
        return $this->belongsTo(CajaTurno::class, 'IdTurno');
    }

    public function cajero ()
    {
        return $this->belongsTo(User::class, 'IdCajero');
    }

    public function comprobantes ()
    {
        return $this->hasMany(CajaComprobantePago::class, 'IdGestionCaja');
    }

    public function comprobantesVigentes ()
    {
        return $this->hasMany(CajaComprobantePago::class, 'IdGestionCaja')
            ->where('IdEstadoComprobante', 4);
    }
}
