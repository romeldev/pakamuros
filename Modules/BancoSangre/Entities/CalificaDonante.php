<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class calificaDonante extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_calificaDonante";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "calificacion",
        "estado"
    ];
    
    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\CalificaDonanteFactory::new();
    }
}
