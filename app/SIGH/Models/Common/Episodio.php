<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;

class Episodio extends ModelSIGH {

    use Compoships, HasCompositePrimaryKey;

    protected $table = 'AtencionesEpisodiosCabecera';

    protected $primaryKey = ['idPaciente', 'idEpisodio'];

    public $incrementing = false;

    protected $fillable = [
        'idPaciente',
        'idEpisodio',
        'FechaApertura',
        'FechaCierre',
    ];

    protected $casts = [
        'idPaciente' => 'integer',
        'idEpisodio' => 'integer',
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
    ];

    public function detalles()
    {
        return $this->hasMany(EpisodioDetalle::class, ['idPaciente', 'idEpisodio'], ['idPaciente', 'idEpisodio']);
    }
}
