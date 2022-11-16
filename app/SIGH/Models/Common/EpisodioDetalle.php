<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;

class EpisodioDetalle extends ModelSIGH {

    use Compoships, HasCompositePrimaryKey;

    protected $table = 'AtencionesEpisodiosDetalle';

    protected $primaryKey = ['idPaciente', 'idEpisodio'];

    protected $fillable = [
        'idPaciente',
        'idEpisodio',
        'idAtencion',
    ];

    protected $casts = [
        'idPaciente' => 'integer',
        'idEpisodio' => 'integer',
        'idAtencion' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'idAtencion', 'IdAtencion');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'idPaciente', 'IdPaciente');
    }

    public function episodio()
    {
        return $this->belongsTo(Episodio::class, ['idPaciente', 'idEpisodio'], ['idPaciente', 'idEpisodio']);
    }
}
