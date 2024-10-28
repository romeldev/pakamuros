<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class KardexMedicamentoAdministracion extends ModelBase
{
    protected $table = "EnfKardexMedicamentoAdministracion";
    protected $primaryKey = "IdMedicamentoAdministracion";
    public $timestamps = false;

    protected $fillable = [
        'IdMedicamento',
        'IdSeguimiento',
        'IdTurno',
        'IdEstado',
        "FechaHoraAdministracion",
        "FechaHoraRegistro",
    ];

    protected $casts = [
        'IdMedicamento' => 'integer',
        'IdSeguimiento' => 'integer',
        'IdTurno' => 'integer',
        'IdEstado' => 'integer',
        "FechaHoraAdministracion" => "datetime",
        "FechaHoraRegistro" => "datetime",
    ];

    public function medicamento()
    {
        return $this->belongsTo(KardexMedicamento::class, 'IdMedicamento')->withDefault();
    }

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
        $this->FechaHoraAdministracion = $data['FechaHoraAdministracion'] ?? now();
        $this->FechaHoraRegistro = $data['FechaHoraRegistro'] ?? now();
        $this->save();

        auditStore($this, $exits ? 'ACTUALIZO' : 'REGISTRO');
        return $this;
    }
}
