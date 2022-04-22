<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class precalifica extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_precalifica";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "precalifica",
        "estado"
    ];
    
    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\PrecalificaFactory::new();
    }
}
