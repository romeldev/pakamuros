<?php
namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\FarmAlmacen;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Maestra\AreaTramitaSeguro;
use App\SIGH\Models\Maestra\Especialidad;

class EmpleadoLugarTrabajoArea extends ModelSIGH {

    protected $table = "EmpleadoLugarTrabajoArea";

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'EmpleadoId',
        'IdNivelArea',
        'IdAreaTrabajo',
    ];

    protected $casts  = [
        'EmpleadoId' => 'integer',
        'IdNivelArea' => 'integer',
        'IdAreaTrabajo' => 'integer',
    ];
    // Definir la relación con Empleado (opcional)
    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'EmpleadoId');
    }

    // Definir la relación con LugarTrabajoArea (opcional)
    public function lugarTrabajoArea()
    {
        return $this->belongsTo(Organigrama::class, 'IdAreaTrabajo', 'IdNodo');
    }
    public function nivelTrabajoArea()
    {
        return $this->belongsTo(TipoArea::class, 'IdNivelArea', 'IdTipoArea');
    }
}
