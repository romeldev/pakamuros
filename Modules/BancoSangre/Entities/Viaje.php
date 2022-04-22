<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class viaje extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_viaje";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "lugar",
        "valorPermanencia",
        "fechaViaje",
        "idbs_expresaPermanencia",
        "idbs_postulante"
    ];
    
    public function expresaPermanencia()
    {
        return $this->belongsTo(expresaPermanencia::class, 'idbs_expresaPermanencia', 'id');
    }

    public function postulante()
    {
        return $this->belongsTo(postulante::class, 'idbs_postulante', 'id');
    }

    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\ViajeFactory::new();
    }
}
