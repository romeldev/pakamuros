<?php

namespace Modules\SIS\Models;

use Illuminate\Database\Eloquent\Model;

class MServicio extends Model
{
    public $timestamps = false;
    protected $table = 'm_servicios';
    protected $primaryKey = 'ser_IdServicio';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $connection = 'sqlsrv_sigh_sis';

    protected $fillable = [
        'ser_IdServicio',
        'ser_CodSer',
        'ser_Descripcion',
        'ser_IdTipoServicio',
        'ser_Uci',
        'ser_Hosp',
        'ser_IdEstado',
    ];

    public function arcs01()
    {
        return $this->hasMany(ARC01::class,'rc01_IdServicio','ser_IdServicio');
    }
}
