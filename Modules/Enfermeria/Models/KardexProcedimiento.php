<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class KardexProcedimiento extends ModelBase
{
    protected $table = "EnfKardexProcedimientos";
    protected $primaryKey = "IdProcedimiento";
    public $timestamps = false;

    protected $fillable = [
        'IdSeguimiento',
        'IdReceta',
        'IdPuntoCarga',
        'IdProducto',
        'IdTurno',
        'IdEstado',
        "FechaHoraEjecucion",
        "FechaHoraRegistro",
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'IdReceta' => 'integer',
        'IdPuntoCarga' => 'integer',
        'IdProducto' => 'integer',
        'IdTurno' => 'integer',
        'IdEstado' => 'integer',
        "FechaHoraEjecucion" => "datetime",
        "FechaHoraRegistro" => "datetime",
    ];

    public function insumo(){
        return $this->hasOneThrough(CatalogoBienInsumo::class, KardexMedicamento::class, 'IdMedicamento', 'IdProducto', 'IdMedicamento', 'IdInsumo');
    }

    public function seguimiento()
    {
        return $this->belongsTo(KardexSeguimiento::class, 'IdSeguimiento')->withDefault();
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class, 'IdTurno')->withDefault();
    }

    public function estado()
    {
        return $this->belongsTo(EstadoEjecucion::class, 'IdEstado')->withDefault();
    }

    public function saveData($data)
    {
        $exits = $this->exists;
        $this->IdMedicamento = $data['IdMedicamento'];
        $this->IdSeguimiento = $data['IdSeguimiento'];
        $this->IdEstado = $data['IdEstado'];
        $this->IdTurno = $data['IdTurno'];
        $this->FechaHoraEjecucion = $data['FechaHoraEjecucion'] ?? now();
        $this->FechaHoraRegistro = $data['FechaHoraRegistro'] ?? now();
        $this->save();

        auditStore($this, $exits ? 'ACTUALIZO' : 'REGISTRO');
        return $this;
    }
}
