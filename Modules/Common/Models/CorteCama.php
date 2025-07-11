<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Empleado;

class CorteCama extends ModelSIGH
{
    protected $table = 'CorteCama';

    protected $primaryKey = 'IdCorteCama';
    public $timestamps = false; // Si no estás usando timestamps

    protected $fillable = [
        'FechaCorte', 
        'IdUsuarioCorte'
    ];
    protected $casts = [
        'FechaCorte' => 'datetime',
        'IdUsuarioCorte'  => 'integer',
    ];
    public function detallesCorte()
    {
        return $this->hasMany(CorteCamaDetalle::class, 'IdCorteCama');
    }
    public function usuarioCorte()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioCorte', 'IdEmpleado');
    }
}
