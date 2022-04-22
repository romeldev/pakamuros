<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class tiposDonante extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_tiposDonante";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "tipoDonante",
        "estado"
    ];
    
    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\TiposDonanteFactory::new();
    }
}
