<?php

namespace Modules\Farmacia\Models;

use App\Models\Paciente;
use Illuminate\Database\Eloquent\Model;
use Awobaz\Compoships\Compoships;

class FarmMovimientoNotaIngreso extends Model
{
    use Compoships;
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "farmMovimientoNotaIngreso";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "MovNumero";

    public function paciente()
    {
        return $this->belongsTo(Paciente::class,'idPaciente','IdPaciente');
    }

    public function tipoCompra()
    {
        return $this->belongsTo(FarmTipoCompra::class,'idTipoCompra','idTipoCompra');
    }
}
