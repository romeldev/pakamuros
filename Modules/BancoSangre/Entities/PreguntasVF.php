<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PreguntasVF extends Model
{

    protected $connection = 'sqlsrv';
    protected $table = "bs_preguntasVF";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "ordenPregunta",
        "pregunta",
        "tieneRePregunta",
        "nCamposResRepregunta",
        "rePregunta",
        "id_utilizaCatalogo"
    ];

    public function catalogo()
    {
        return $this->belongsTo(utilizaCatalogo::class, 'id_utilizaCatalogo', 'id');
    }
}
