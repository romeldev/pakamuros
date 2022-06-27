<?php

namespace App\Models\Facturacion;

use App\Models\Farmacia\FactCatalogoBienesInsumos;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Awobaz\Compoships\Compoships;

class FarmPreVenta extends Model
{
    use Compoships;
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "farmPreVenta";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "idPreventa";

}
