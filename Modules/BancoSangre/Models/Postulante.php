<?php

namespace Modules\BancoSangre\Models;

use App\Models\Paciente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Postulante extends Model
{

    protected $table = "bs_postulantes";
    protected $dateFormat = "d-m-Y H:i:s";

    protected $fillable = [
        "idPacienteGalanhos",
        "correo",
        "lugarTrabajo"
    ];

    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class);
    }

    public function viajes()
    {
        return $this->hasMany(Viaje::class);
    }

    public function donaciones()
    {
        return $this->hasMany(Donante::class);
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'idPacienteGalanhos', 'IdPaciente');
    }

    public function updatePaciente($newData)
    {
        $paciente = $this->paciente;
        if (isset($newData->idEstadoCivil)) {
            $paciente->IdEstadoCivil = $newData->idEstadoCivil;
        }
        if (isset($newData->idTipoOcupacion)) {
            $paciente->IdTipoOcupacion = $newData->idTipoOcupacion;
        }
        if (isset($newData->telefono)) {
            $paciente->Telefono = $newData->telefono;
        }
        if (isset($newData->email)) {
            $paciente->Email = $newData->email;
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

        if ($postulante->no_apto_perm) {
            throw new \Exception("Postulante no apto permanentemente", 1);
        }
        return $postulante;
    }
}
