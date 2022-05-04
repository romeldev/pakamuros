<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Postulante extends Model
{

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
        return $this->hasMany(Solicitud::class, 'id_postulante');
    }

    public function viajes()
    {
        return $this->hasMany(Viaje::class, 'id_postulante');
    }

    public function donaciones()
    {
        return $this->hasMany(Donante::class, 'id_postulante');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'idPacienteGalanhos');
    }

    public function updatePaciente($newData)
    {
        $paciente = $this->paciente;
        if (isset($newData->idEstadoCivil)) {
            $paciente->idEstadoCivil = $newData->idEstadoCivil;
        }
        if (isset($newData->idTipoOcupacion)) {
            $paciente->idTipoOcupacion = $newData->idTipoOcupacion;
        }
        if (isset($newData->telefono)) {
            $paciente->telefono = $newData->telefono;
        }
        if (isset($newData->email)) {
            $paciente->email = $newData->email;
        }
        $paciente->save();
    }

    static function createOrGet($paciente): Postulante
    {
        $postulante = Postulante::where('idPacienteGalanhos', $paciente->IdPaciente)->first();

        if (!$postulante) {
            $postulante = new self;
            $postulante->idPacienteGalanhos = $paciente->IdPaciente;
            $postulante->save();
        }
        return $postulante;
    }
}
