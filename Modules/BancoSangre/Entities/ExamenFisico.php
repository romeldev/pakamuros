<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class examenFisico extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_examenFisico";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "valor1",
        "valor2",
        "idbs_solicitudes",
        "idbs_signosVitales",
        "idbs_especialista_evalua"
    ];

    public function solicitudes()
    {
        return $this->belongsTo(solicitudes::class, 'idbs_solicitudes', 'id');
   
    }

    public function signosVitales()
    {
        return $this->belongsTo(signosVitales::class, 'idbs_signosVitales', 'id');
   
    }

    public function especialistaEvalua()
    {
        return $this->belongsTo(especialista::class, 'idbs_especialista_evalua', 'id');
   
    }
    
    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\ExamenFisicoFactory::new();
    }
}
