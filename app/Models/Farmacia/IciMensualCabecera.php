<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class IciMensualCabecera extends Model
{
    //protected $connection = "sqlsrv_sigh";
    protected $table = 'ici_mensual_cabecera';
    public $incrementing = false;
    protected $appends = ["almacen_descripcion"];
    protected $fillable = ['usuario_autoriza'];
    public $timestamps = false;

    public function getEstadoAttribute($value)
    {
        return $value==0?"POR REVISIÓN":"AUTORIZADO";
    }

    public function getTipoPreAttribute($value)
    {
        return $value=="A"?"Almacén":"Farmacia";
    }

    public function getAlmacenDescripcionAttribute()
    {
        return FarmAlmacen::select('descripcion')
            ->where('codigoSISMED', $this->codigo_pre)
            ->where('idTipoSuministro', $this->tipsum == 'S' ? '01' : '02')
            ->first()->descripcion;
    }
}
