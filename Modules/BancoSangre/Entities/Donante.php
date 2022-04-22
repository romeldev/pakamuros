<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class donante extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_donante";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "codigo",
        "fechaConsentimiento",
        "idbs_consentimiento",
        "idbs_postulante",
        "idbs_especialista",
        "idbs_solicitudes"
    ];

    public function consentimiento()
    {
        return $this->belongsTo(consentimiento::class, 'idbs_consentimiento', 'id');
    }

    public function postulante()
    {
        return $this->belongsTo(postulante::class, 'idbs_postulante', 'id');
    }
    
    public function especialista()
    {
        return $this->belongsTo(especialista::class, 'idbs_especialista', 'id');
    }

    public function solicitud()
    {
        return $this->belongsTo(solicitudes::class, 'idbs_solicitudes', 'id');
    }

    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\DonanteFactory::new();
    }
}
