<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class signosVitales extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_signosVitales";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "signoVital",
        "abreviatura",
        "nValores",
        "unidadPresValor",
        "estado"
    ];
    
    
    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\SignosVitalesFactory::new();
    }
}
