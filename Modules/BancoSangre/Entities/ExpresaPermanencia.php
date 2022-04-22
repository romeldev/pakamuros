<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class expresaPermanencia extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_expresaPermanencia";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "nombre",
        "estado"
    ];
    
    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\ExpresaPermanenciaFactory::new();
    }
}
