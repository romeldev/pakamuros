<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class postulante extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_postulante";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "idPacienteGalanhos",
        "correo",
        "lugarTrabajo"
    ];

    public function solicitudes()
    {
        return $this->hasMany(solicitudes::class, 'id', 'idbs_postulante');
    }

    public function viajes()
    {
        return $this->hasMany(viaje::class, 'id', 'idbs_postulante');
    }

    public function donaciones()
    {
        return $this->hasMany(donante::class, 'id', 'idbs_postulante');
    }

    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\PostulanteFactory::new();
    }
}
