<?php

namespace App\Models\Facturacion;

use App\Models\Paciente;
use Illuminate\Database\Eloquent\Model;
use Awobaz\Compoships\Compoships;

class FarmTipoCompra extends Model
{
    use Compoships;
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "farmTipoCompra";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "idTipoCompra";

}
