<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\RecetaServ;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Common\Models\FactPuntoCarga;

class KardexSolicitudEjecutada extends ModelBase
{
    use SoftDeletes;
    protected $table = "EnfKardexSolicitudesEjecutadas";
    protected $primaryKey = "IdSolicitudEjecutada";
    public $timestamps = false;

    protected $fillable = [
        'IdSeguimiento',
        'IdReceta',
        'IdRecetaItem',
        'IdProducto',
        'Cantidad',
        'IdTurno',
        'IdEstado',
        "FechaHoraEjecucion",
        "FechaHoraRegistro",
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'IdReceta' => 'integer',
        'IdRecetaItem' => 'integer',
        'IdProducto' => 'integer',
        'Cantidad' => 'integer',
        'IdTurno' => 'integer',
        'IdEstado' => 'integer',
        "FechaHoraEjecucion" => "datetime",
        "FechaHoraRegistro" => "datetime",
    ];

    public function item(){
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto')->withDefault();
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

    public function receta(){
        return $this->belongsTo(RecetaServ::class, 'IdReceta')->withDefault();
    }

    public function puntoCarga(){
        return $this->hasOneThrough(
            FactPuntoCarga::class,
            RecetaServ::class,
            'IdReceta',
            'IdPuntoCarga',
            'IdReceta',
            'IdPuntoCarga'
        );
    }

    public function saveData($data)
    {
        $exits = isset($this->IdSolicitudEjecutada);
        $this->IdSeguimiento    = $data['IdSeguimiento'];
        $this->IdReceta         = $data['IdReceta'];
        $this->IdRecetaItem     = $data['IdRecetaItem'];
        $this->IdProducto       = $data['IdProducto'];
        $this->Cantidad         = $data['Cantidad'];
        $this->IdTurno          = $data['IdTurno'];
        $this->IdEstado         = $data['IdEstado'];
        $this->FechaHoraEjecucion   = $data['FechaHoraEjecucion'] ?? now();
        $this->FechaHoraRegistro    = $data['FechaHoraRegistro'] ?? now();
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
