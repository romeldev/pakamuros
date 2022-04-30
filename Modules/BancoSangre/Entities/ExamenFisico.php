<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExamenFisico extends Model
{

    protected $connection = 'sqlsrv';
    protected $table = "bs_examenFisico";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "valor1",
        "valor2",
        "id_solicitudes",
        "id_signosVitales",
        "id_especialista_evalua"
    ];

    public function solicitudes()
    {
        return $this->belongsTo(solicitudes::class, 'id_solicitudes', 'id');

    }

    public function signosVitales()
    {
        return $this->belongsTo(signosVitales::class, 'id_signosVitales', 'id');

    }

    public function especialistaEvalua()
    {
        return $this->belongsTo(especialista::class, 'id_especialista_evalua', 'id');

    }

}
