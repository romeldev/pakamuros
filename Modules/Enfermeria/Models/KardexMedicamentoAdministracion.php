<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KardexMedicamentoAdministracion extends ModelBase
{
    use SoftDeletes;
    protected $table = "EnfKardexMedicamentoAdministracion";
    protected $primaryKey = "IdMedicamentoAdministracion";
    public $timestamps = false;

    protected $fillable = [
        'IdMedicamento',
        'IdSeguimiento',
        'IdTurno',
        'IdEstado',
        "FechaHoraEjecucion",
        "FechaHoraRegistro",
    ];

    protected $casts = [
        'IdMedicamento' => 'integer',
        'IdSeguimiento' => 'integer',
        'IdTurno' => 'integer',
        'IdEstado' => 'integer',
        "FechaHoraEjecucion" => "datetime",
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
        $exits = isset($this->IdMedicamentoAdministracion);
        $this->IdMedicamento = $data['IdMedicamento'];
        $this->IdSeguimiento = $data['IdSeguimiento'];
        $this->IdEstado = $data['IdEstado'];
        $this->IdTurno = $data['IdTurno'];
        $this->FechaHoraEjecucion = $data['FechaHoraEjecucion'] ?? now();
        $this->FechaHoraRegistro = $data['FechaHoraRegistro'] ?? now();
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
